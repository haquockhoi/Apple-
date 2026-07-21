<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashFlow;
use App\Models\CashFlowCategory;
use App\Models\CashParty;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CashFlowController extends Controller
{
    public function index()
    {
        $this->syncSourceData();

        return view('admin.cash-flow.index', [
            'categories' => CashFlowCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'direction']),
            'users' => Schema::hasTable('users')
                ? DB::table('users')->orderBy('name')->get(['id', 'name'])
                : collect(),
            'employees' => Schema::hasTable('employees')
                ? DB::table('employees')
                    ->orderByRaw("COALESCE(fullname, name)")
                    ->get(['id', 'name', 'fullname'])
                : collect(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->syncSourceData();

        [$from, $to, $rangeLabel] = $this->resolveRange($request);

        $query = $this->baseQuery();
        $this->applyFilters($query, $request, $from, $to);

        $total = (clone $query)->count('cf.id');

        $perPage = max(10, min(100, (int) $request->input('per_page', 15)));
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($lastPage, (int) $request->input('page', 1)));

        $rows = $query
            ->orderByDesc('cf.occurred_at')
            ->orderByDesc('cf.id')
            ->forPage($page, $perPage)
            ->get([
                'cf.id',
                'cf.code',
                'cf.fund_type',
                'cf.direction',
                'cf.category_id',
                'cf.category_name',
                'cf.party_type',
                'cf.party_id',
                'cf.party_name',
                'cf.party_phone',
                'cf.amount',
                'cf.occurred_at',
                'cf.employee_id',
                'cf.status',
                'cf.accounting',
                'cf.debt_status',
                'cf.note',
                'cf.source_type',
                'cf.source_id',
                'cf.created_at',
                'u.name as creator_name',
                DB::raw("COALESCE(e.fullname, e.name, '') as employee_name"),
            ])
            ->map(function ($row) {
                $sourceType = trim((string) $row->source_type);
                $canChange = $row->status !== 'cancelled';

                return [
                    'id' => (int) $row->id,
                    'code' => $row->code,
                    'fund_type' => $row->fund_type,
                    'direction' => $row->direction,
                    'category_id' => $row->category_id ? (int) $row->category_id : null,
                    'category_name' => $row->category_name ?: ($row->direction === 'receipt' ? 'Phiếu thu' : 'Phiếu chi'),
                    'party_type' => $row->party_type,
                    'party_id' => $row->party_id ? (int) $row->party_id : null,
                    'party_name' => $row->party_name ?: 'Khác',
                    'party_phone' => $row->party_phone,
                    'amount' => (float) $row->amount,
                    'signed_amount' => $row->direction === 'payment'
                        ? -1 * (float) $row->amount
                        : (float) $row->amount,
                    'occurred_at' => Carbon::parse($row->occurred_at)->format('d/m/Y H:i'),
                    'occurred_at_value' => Carbon::parse($row->occurred_at)->format('Y-m-d\TH:i'),
                    'employee_id' => $row->employee_id ? (int) $row->employee_id : null,
                    'status' => $row->status,
                    'accounting' => (bool) $row->accounting,
                    'debt_status' => $row->debt_status,
                    'note' => $row->note,
                    'source_type' => $sourceType ?: 'manual',
                    'source_id' => $row->source_id ? (int) $row->source_id : null,
                    'creator_name' => $row->creator_name ?: '',
                    'employee_name' => $row->employee_name ?: '',
                    'created_at' => $row->created_at
                        ? Carbon::parse($row->created_at)->format('d/m/Y H:i')
                        : '',
                    'can_edit' => $canChange,
                    'can_cancel' => $canChange,
                    'print_url' => route('admin.cash-flow.print', $row->id),
                ];
            });

        $summary = $this->summary($request, $from, $to);

        return response()->json([
            'rows' => $rows,
            'summary' => $summary,
            'range_label' => $rangeLabel,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
                'from' => $total ? (($page - 1) * $perPage) + 1 : 0,
                'to' => min($page * $perPage, $total),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'direction' => ['required', Rule::in(['receipt', 'payment'])],
            'fund_type' => ['required', Rule::in(['cash', 'bank', 'ewallet'])],
            'category_id' => ['required', 'integer', 'exists:cash_flow_categories,id'],
            'party_type' => ['nullable', Rule::in(['customer', 'supplier', 'employee', 'other'])],
            'party_id' => ['nullable', 'integer'],
            'party_name' => ['nullable', 'string', 'max:255'],
            'party_phone' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:1'],
            'occurred_at' => ['required', 'date'],
            'employee_id' => ['nullable', 'integer'],
            'accounting' => ['nullable', 'boolean'],
            'debt_status' => ['nullable', Rule::in(['counted', 'not_counted', 'no_debt'])],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $category = CashFlowCategory::query()->findOrFail($validated['category_id']);

        if (!in_array($category->direction, [$validated['direction'], 'both'], true)) {
            return response()->json([
                'message' => 'Loại thu chi không phù hợp với phiếu đang tạo.',
            ], 422);
        }

        $cashFlow = DB::transaction(function () use ($validated, $category) {
            return CashFlow::query()->create([
                'code' => $this->generateCode($validated['direction']),
                'fund_type' => $validated['fund_type'],
                'direction' => $validated['direction'],
                'category_id' => $category->id,
                'category_name' => $category->name,
                'party_type' => $validated['party_type'] ?? 'other',
                'party_id' => $validated['party_id'] ?? null,
                'party_name' => trim((string) ($validated['party_name'] ?? '')) ?: 'Khác',
                'party_phone' => trim((string) ($validated['party_phone'] ?? '')) ?: null,
                'amount' => $validated['amount'],
                'occurred_at' => Carbon::parse($validated['occurred_at']),
                'user_id' => auth()->id(),
                'employee_id' => $validated['employee_id'] ?? null,
                'status' => 'paid',
                'accounting' => (bool) ($validated['accounting'] ?? true),
                'debt_status' => $validated['debt_status'] ?? 'no_debt',
                'note' => trim((string) ($validated['note'] ?? '')) ?: null,
                'source_type' => 'manual',
            ]);
        });

        return response()->json([
            'message' => $validated['direction'] === 'receipt'
                ? 'Đã tạo phiếu thu thành công.'
                : 'Đã tạo phiếu chi thành công.',
            'data' => [
                'id' => $cashFlow->id,
                'code' => $cashFlow->code,
                'print_url' => route('admin.cash-flow.print', $cashFlow),
            ],
        ]);
    }

    public function update(Request $request, CashFlow $cashFlow): JsonResponse
    {
        if ($cashFlow->status === 'cancelled') {
            return response()->json([
                'message' => 'Phiếu đã hủy nên không thể chỉnh sửa.',
            ], 422);
        }

        $validated = $request->validate([
            'direction' => ['required', Rule::in(['receipt', 'payment'])],
            'fund_type' => ['required', Rule::in(['cash', 'bank', 'ewallet'])],
            'category_id' => ['required', 'integer', 'exists:cash_flow_categories,id'],
            'party_type' => ['nullable', Rule::in(['customer', 'supplier', 'employee', 'other'])],
            'party_id' => ['nullable', 'integer'],
            'party_name' => ['nullable', 'string', 'max:255'],
            'party_phone' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:1'],
            'occurred_at' => ['required', 'date'],
            'employee_id' => ['nullable', 'integer'],
            'accounting' => ['nullable', 'boolean'],
            'debt_status' => ['nullable', Rule::in(['counted', 'not_counted', 'no_debt'])],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $category = CashFlowCategory::query()->findOrFail($validated['category_id']);

        if (!in_array($category->direction, [$validated['direction'], 'both'], true)) {
            return response()->json([
                'message' => 'Loại thu chi không phù hợp với phiếu đang chỉnh sửa.',
            ], 422);
        }

        DB::transaction(function () use ($cashFlow, $validated, $category) {
            $meta = is_array($cashFlow->meta) ? $cashFlow->meta : [];
            $meta['manual_override'] = true;
            $meta['manual_override_action'] = 'updated';
            $meta['manual_override_at'] = now()->toDateTimeString();

            $cashFlow->update([
                'fund_type' => $validated['fund_type'],
                'direction' => $validated['direction'],
                'category_id' => $category->id,
                'category_name' => $category->name,
                'party_type' => $validated['party_type'] ?? 'other',
                'party_id' => $validated['party_id'] ?? null,
                'party_name' => trim((string) ($validated['party_name'] ?? '')) ?: 'Khác',
                'party_phone' => trim((string) ($validated['party_phone'] ?? '')) ?: null,
                'amount' => $validated['amount'],
                'occurred_at' => Carbon::parse($validated['occurred_at']),
                'employee_id' => $validated['employee_id'] ?? null,
                'accounting' => (bool) ($validated['accounting'] ?? true),
                'debt_status' => $validated['debt_status'] ?? 'no_debt',
                'note' => trim((string) ($validated['note'] ?? '')) ?: null,
                'meta' => $meta,
            ]);
        });

        return response()->json([
            'message' => 'Đã cập nhật phiếu thành công.',
            'data' => [
                'id' => $cashFlow->id,
                'code' => $cashFlow->code,
                'print_url' => route('admin.cash-flow.print', $cashFlow),
            ],
        ]);
    }

    public function cancel(CashFlow $cashFlow): JsonResponse
    {
        if ($cashFlow->status === 'cancelled') {
            return response()->json(['message' => 'Phiếu đã được hủy trước đó.']);
        }

        $meta = is_array($cashFlow->meta) ? $cashFlow->meta : [];
        $meta['manual_override'] = true;
        $meta['manual_override_action'] = 'cancelled';
        $meta['manual_override_at'] = now()->toDateTimeString();

        $cashFlow->update([
            'status' => 'cancelled',
            'meta' => $meta,
        ]);

        return response()->json(['message' => 'Đã hủy phiếu thành công.']);
    }

    public function parties(Request $request): JsonResponse
    {
        $type = $request->string('type')->toString() ?: 'all';
        $keyword = trim($request->string('q')->toString());
        $limit = 20;
        $items = collect();

        if (in_array($type, ['all', 'customer'], true) && Schema::hasTable('customers')) {
            $q = DB::table('customers')
                ->select('id', 'name', 'phone', DB::raw("'customer' as type"));

            if ($keyword !== '') {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('customer_code', 'like', '%' . $keyword . '%')
                        ->orWhere('code', 'like', '%' . $keyword . '%');
                });
            }

            $items = $items->merge($q->limit($limit)->get());
        }

        if (in_array($type, ['all', 'supplier'], true) && Schema::hasTable('suppliers')) {
            $q = DB::table('suppliers')
                ->select('id', 'name', 'phone', DB::raw("'supplier' as type"));

            if ($keyword !== '') {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('supplier_code', 'like', '%' . $keyword . '%')
                        ->orWhere('code', 'like', '%' . $keyword . '%');
                });
            }

            $items = $items->merge($q->limit($limit)->get());
        }

        if (in_array($type, ['all', 'employee'], true) && Schema::hasTable('employees')) {
            $q = DB::table('employees')
                ->select(
                    'id',
                    DB::raw("COALESCE(fullname, name) as name"),
                    'phone',
                    DB::raw("'employee' as type")
                );

            if ($keyword !== '') {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('fullname', 'like', '%' . $keyword . '%')
                        ->orWhere('name', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('code', 'like', '%' . $keyword . '%');
                });
            }

            $items = $items->merge($q->limit($limit)->get());
        }

        if (in_array($type, ['all', 'other'], true) && Schema::hasTable('cash_parties')) {
            $q = DB::table('cash_parties')->select('id', 'name', 'phone', 'type');

            if ($type !== 'all') {
                $q->where('type', 'other');
            }

            if ($keyword !== '') {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('code', 'like', '%' . $keyword . '%');
                });
            }

            $items = $items->merge($q->limit($limit)->get());
        }

        return response()->json([
            'items' => $items
                ->take($limit)
                ->values()
                ->map(fn ($item) => [
                    'id' => (int) $item->id,
                    'type' => $item->type,
                    'name' => $item->name,
                    'phone' => $item->phone,
                ]),
        ]);
    }

    public function storeParty(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['other'])],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:100'],
            'ward' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $party = CashParty::query()->create($validated);

        return response()->json([
            'message' => 'Đã tạo người nộp/nhận.',
            'data' => [
                'id' => $party->id,
                'type' => $party->type,
                'name' => $party->name,
                'phone' => $party->phone,
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->syncSourceData();
        [$from, $to, $rangeLabel] = $this->resolveRange($request);

        $query = $this->baseQuery();
        $this->applyFilters($query, $request, $from, $to);

        $rows = $query
            ->orderByDesc('cf.occurred_at')
            ->orderByDesc('cf.id')
            ->get([
                'cf.code',
                'cf.occurred_at',
                'cf.direction',
                'cf.category_name',
                'cf.party_name',
                'cf.amount',
                'cf.status',
                'cf.note',
                'u.name as creator_name',
            ]);

        $filename = 'SoQuy_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows, $rangeLabel) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['SỔ QUỸ']);
            fputcsv($out, [$rangeLabel]);
            fputcsv($out, [
                'Mã phiếu',
                'Thời gian',
                'Loại chứng từ',
                'Loại thu chi',
                'Người nộp/nhận',
                'Giá trị',
                'Trạng thái',
                'Người tạo',
                'Ghi chú',
            ]);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->code,
                    Carbon::parse($row->occurred_at)->format('d/m/Y H:i'),
                    $row->direction === 'receipt' ? 'Phiếu thu' : 'Phiếu chi',
                    $row->category_name,
                    $row->party_name,
                    $row->direction === 'payment'
                        ? -1 * (float) $row->amount
                        : (float) $row->amount,
                    $row->status === 'paid' ? 'Đã thanh toán' : 'Đã hủy',
                    $row->creator_name,
                    $row->note,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function print(CashFlow $cashFlow)
    {
        return response()->view('admin.cash-flow.print', [
            'cashFlow' => $cashFlow,
            'creator' => $cashFlow->user_id && Schema::hasTable('users')
                ? DB::table('users')->where('id', $cashFlow->user_id)->value('name')
                : null,
        ]);
    }

    private function baseQuery(): Builder
    {
        return DB::table('cash_flows as cf')
            ->leftJoin('users as u', 'u.id', '=', 'cf.user_id')
            ->leftJoin('employees as e', 'e.id', '=', 'cf.employee_id');
    }

    private function applyFilters(
        Builder $query,
        Request $request,
        ?Carbon $from,
        ?Carbon $to,
        bool $includeTime = true
    ): void {
        if ($includeTime && $from && $to) {
            $query->whereBetween('cf.occurred_at', [
                $from->copy()->startOfDay()->format('Y-m-d H:i:s'),
                $to->copy()->endOfDay()->format('Y-m-d H:i:s'),
            ]);
        }

        $fundType = $request->string('fund_type')->toString() ?: 'cash';
        if ($fundType !== 'all') {
            $query->where('cf.fund_type', $fundType);
        }

        $search = trim($request->string('search')->toString());
        if ($search !== '') {
            $query->where('cf.code', 'like', '%' . $search . '%');
        }

        $directions = $this->csvValues($request->input('directions'));
        if ($directions) {
            $query->whereIn('cf.direction', $directions);
        }

        $categoryId = (int) $request->input('category_id', 0);
        if ($categoryId > 0) {
            $query->where('cf.category_id', $categoryId);
        }

        $statuses = $this->csvValues($request->input('statuses'));
        if ($statuses) {
            $query->whereIn('cf.status', $statuses);
        }

        $accounting = $request->string('accounting')->toString() ?: 'all';
        if ($accounting === 'yes') {
            $query->where('cf.accounting', 1);
        } elseif ($accounting === 'no') {
            $query->where('cf.accounting', 0);
        }

        $creatorId = (int) $request->input('creator_id', 0);
        if ($creatorId > 0) {
            $query->where('cf.user_id', $creatorId);
        }

        $employeeId = (int) $request->input('employee_id', 0);
        if ($employeeId > 0) {
            $query->where('cf.employee_id', $employeeId);
        }

        $partyType = $request->string('party_type')->toString() ?: 'all';
        if ($partyType !== 'all') {
            $query->where('cf.party_type', $partyType);
        }

        $partyKeyword = trim($request->string('party_keyword')->toString());
        if ($partyKeyword !== '') {
            $query->where(function ($sub) use ($partyKeyword) {
                $sub->where('cf.party_name', 'like', '%' . $partyKeyword . '%')
                    ->orWhere('cf.party_phone', 'like', '%' . $partyKeyword . '%');
            });
        }

        $partyPhone = trim($request->string('party_phone')->toString());
        if ($partyPhone !== '') {
            $query->where('cf.party_phone', 'like', '%' . $partyPhone . '%');
        }

        $debtStatuses = $this->csvValues($request->input('debt_statuses'));
        if ($debtStatuses) {
            $query->whereIn('cf.debt_status', $debtStatuses);
        }
    }

    private function summary(Request $request, ?Carbon $from, ?Carbon $to): array
    {
        $openingQuery = $this->baseQuery();
        $this->applyFilters($openingQuery, $request, null, null, false);
        $openingQuery->where('cf.status', 'paid');

        if ($from) {
            $openingQuery->where('cf.occurred_at', '<', $from->copy()->startOfDay()->format('Y-m-d H:i:s'));
        } else {
            $openingQuery->whereRaw('1 = 0');
        }

        $opening = $this->netValue($openingQuery);

        $periodQuery = $this->baseQuery();
        $this->applyFilters($periodQuery, $request, $from, $to);
        $periodQuery->where('cf.status', 'paid');

        $receipt = (float) (clone $periodQuery)
            ->where('cf.direction', 'receipt')
            ->sum('cf.amount');

        $payment = (float) (clone $periodQuery)
            ->where('cf.direction', 'payment')
            ->sum('cf.amount');

        return [
            'opening' => $opening,
            'receipt' => $receipt,
            'payment' => $payment,
            'balance' => $opening + $receipt - $payment,
        ];
    }

    private function netValue(Builder $query): float
    {
        $receipt = (float) (clone $query)
            ->where('cf.direction', 'receipt')
            ->sum('cf.amount');

        $payment = (float) (clone $query)
            ->where('cf.direction', 'payment')
            ->sum('cf.amount');

        return $receipt - $payment;
    }

    private function resolveRange(Request $request): array
    {
        $preset = $request->string('preset')->toString() ?: 'this_month';
        $today = now()->startOfDay();

        if ($preset === 'custom') {
            $from = $request->filled('from')
                ? Carbon::parse($request->input('from'))->startOfDay()
                : $today->copy();

            $to = $request->filled('to')
                ? Carbon::parse($request->input('to'))->startOfDay()
                : $from->copy();

            if ($to->lt($from)) {
                [$from, $to] = [$to, $from];
            }

            return [
                $from,
                $to,
                'Từ ngày ' . $from->format('d/m/Y') . ' đến ngày ' . $to->format('d/m/Y'),
            ];
        }

        return match ($preset) {
            'today' => [$today->copy(), $today->copy(), 'Hôm nay'],
            'yesterday' => [
                $today->copy()->subDay(),
                $today->copy()->subDay(),
                'Hôm qua',
            ],
            'this_week' => [
                $today->copy()->startOfWeek(Carbon::MONDAY),
                $today->copy()->endOfWeek(Carbon::SUNDAY),
                'Tuần này',
            ],
            'last_week' => [
                $today->copy()->subWeek()->startOfWeek(Carbon::MONDAY),
                $today->copy()->subWeek()->endOfWeek(Carbon::SUNDAY),
                'Tuần trước',
            ],
            'last_7_days' => [
                $today->copy()->subDays(6),
                $today->copy(),
                '7 ngày qua',
            ],
            'last_month' => [
                $today->copy()->subMonthNoOverflow()->startOfMonth(),
                $today->copy()->subMonthNoOverflow()->endOfMonth(),
                'Tháng trước',
            ],
            'last_30_days' => [
                $today->copy()->subDays(29),
                $today->copy(),
                '30 ngày qua',
            ],
            'this_quarter' => [
                $today->copy()->startOfQuarter(),
                $today->copy()->endOfQuarter(),
                'Quý này',
            ],
            'last_quarter' => [
                $today->copy()->subQuarter()->startOfQuarter(),
                $today->copy()->subQuarter()->endOfQuarter(),
                'Quý trước',
            ],
            'this_year' => [
                $today->copy()->startOfYear(),
                $today->copy()->endOfYear(),
                'Năm nay',
            ],
            'last_year' => [
                $today->copy()->subYear()->startOfYear(),
                $today->copy()->subYear()->endOfYear(),
                'Năm trước',
            ],
            'all' => [null, null, 'Toàn thời gian'],
            default => [
                $today->copy()->startOfMonth(),
                $today->copy()->endOfMonth(),
                'Tháng này',
            ],
        };
    }

    private function csvValues(mixed $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }

        return array_values(array_filter(array_map(
            'trim',
            explode(',', (string) $value)
        )));
    }

    private function generateCode(string $direction): string
    {
        $prefix = $direction === 'receipt' ? 'PT' : 'PC';
        $nextId = ((int) CashFlow::query()->max('id')) + 1;

        return $prefix . now()->format('Ymd') . str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
    }

    private function syncSourceData(): void
    {
        if (!Schema::hasTable('cash_flows') || !Schema::hasTable('cash_flow_categories')) {
            return;
        }

        $receiptCategory = DB::table('cash_flow_categories')
            ->where('code', 'THU_BAN_HANG')
            ->first();

        $paymentCategory = DB::table('cash_flow_categories')
            ->where('code', 'CHI_NHAP_HANG')
            ->first();

        if ($receiptCategory && Schema::hasTable('orders')) {
            $orders = DB::table('orders as o')
                ->leftJoin('customers as c', 'c.id', '=', 'o.customer_id')
                ->whereIn('o.status', ['completed', 'cancelled'])
                ->get([
                    'o.id',
                    'o.user_id',
                    'o.customer_id',
                    'o.customer_name',
                    'o.customer_phone',
                    'o.order_date',
                    'o.customer_need_pay',
                    'o.total_amount',
                    'o.payment_method',
                    'o.status',
                    'o.note',
                    'o.created_at',
                    'c.name as customer_master_name',
                    'c.phone as customer_master_phone',
                ]);

            foreach ($orders as $order) {
                $amount = (float) ($order->customer_need_pay ?: $order->total_amount);
                if ($amount <= 0) {
                    continue;
                }

                $occurredAt = $this->sourceDateTime($order->order_date, $order->created_at);

                $existingCashFlow = DB::table('cash_flows')
                    ->where('source_type', 'order')
                    ->where('source_id', $order->id)
                    ->first(['meta']);

                if ($existingCashFlow && $this->hasManualOverride($existingCashFlow->meta)) {
                    continue;
                }

                DB::table('cash_flows')->updateOrInsert(
                    [
                        'source_type' => 'order',
                        'source_id' => $order->id,
                    ],
                    [
                        'code' => 'TTHD' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                        'fund_type' => $this->mapFundType($order->payment_method),
                        'direction' => 'receipt',
                        'category_id' => $receiptCategory->id,
                        'category_name' => $receiptCategory->name,
                        'party_type' => 'customer',
                        'party_id' => $order->customer_id,
                        'party_name' => $order->customer_name
                            ?: $order->customer_master_name
                            ?: 'Khách lẻ',
                        'party_phone' => $order->customer_phone
                            ?: $order->customer_master_phone,
                        'amount' => $amount,
                        'occurred_at' => $occurredAt,
                        'user_id' => $order->user_id,
                        'employee_id' => null,
                        'status' => $order->status === 'cancelled' ? 'cancelled' : 'paid',
                        'accounting' => 1,
                        'debt_status' => 'no_debt',
                        'note' => $order->note,
                        'meta' => json_encode(['order_id' => $order->id], JSON_UNESCAPED_UNICODE),
                        'created_at' => $order->created_at ?: now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        if ($paymentCategory && Schema::hasTable('purchase_orders')) {
            $purchaseOrders = DB::table('purchase_orders as po')
                ->leftJoin('suppliers as s', 's.id', '=', 'po.supplier_id')
                ->whereIn('po.status', ['completed', 'cancelled'])
                ->get([
                    'po.id',
                    'po.code',
                    'po.supplier_id',
                    'po.user_id',
                    'po.purchase_date',
                    'po.total_amount',
                    'po.status',
                    'po.note',
                    'po.created_at',
                    's.name as supplier_name',
                    's.phone as supplier_phone',
                ]);

            foreach ($purchaseOrders as $purchaseOrder) {
                $amount = (float) $purchaseOrder->total_amount;
                if ($amount <= 0) {
                    continue;
                }

                $occurredAt = $this->sourceDateTime(
                    $purchaseOrder->purchase_date,
                    $purchaseOrder->created_at
                );

                $existingCashFlow = DB::table('cash_flows')
                    ->where('source_type', 'purchase_order')
                    ->where('source_id', $purchaseOrder->id)
                    ->first(['meta']);

                if ($existingCashFlow && $this->hasManualOverride($existingCashFlow->meta)) {
                    continue;
                }

                DB::table('cash_flows')->updateOrInsert(
                    [
                        'source_type' => 'purchase_order',
                        'source_id' => $purchaseOrder->id,
                    ],
                    [
                        'code' => 'TTNCC' . str_pad((string) $purchaseOrder->id, 6, '0', STR_PAD_LEFT),
                        'fund_type' => 'cash',
                        'direction' => 'payment',
                        'category_id' => $paymentCategory->id,
                        'category_name' => $paymentCategory->name,
                        'party_type' => 'supplier',
                        'party_id' => $purchaseOrder->supplier_id,
                        'party_name' => $purchaseOrder->supplier_name ?: 'Nhà cung cấp khác',
                        'party_phone' => $purchaseOrder->supplier_phone,
                        'amount' => $amount,
                        'occurred_at' => $occurredAt,
                        'user_id' => $purchaseOrder->user_id,
                        'employee_id' => null,
                        'status' => $purchaseOrder->status === 'cancelled' ? 'cancelled' : 'paid',
                        'accounting' => 1,
                        'debt_status' => 'no_debt',
                        'note' => $purchaseOrder->note,
                        'meta' => json_encode([
                            'purchase_order_id' => $purchaseOrder->id,
                            'purchase_order_code' => $purchaseOrder->code,
                        ], JSON_UNESCAPED_UNICODE),
                        'created_at' => $purchaseOrder->created_at ?: now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    private function hasManualOverride(mixed $meta): bool
    {
        if (is_array($meta)) {
            $decoded = $meta;
        } else {
            $decoded = json_decode((string) $meta, true);
        }

        return is_array($decoded) && (bool) ($decoded['manual_override'] ?? false);
    }

    private function isManualCashFlow(CashFlow $cashFlow): bool
    {
        $sourceType = trim((string) $cashFlow->source_type);

        return $sourceType === '' || $sourceType === 'manual';
    }

    private function sourceDateTime(?string $date, ?string $createdAt): string
    {
        $datePart = $date
            ? Carbon::parse($date)->format('Y-m-d')
            : Carbon::parse($createdAt ?: now())->format('Y-m-d');

        $timePart = $createdAt
            ? Carbon::parse($createdAt)->format('H:i:s')
            : '12:00:00';

        return $datePart . ' ' . $timePart;
    }

    private function mapFundType(?string $paymentMethod): string
    {
        $value = mb_strtolower(trim((string) $paymentMethod));

        if (str_contains($value, 'ngân hàng') || str_contains($value, 'chuyển khoản')) {
            return 'bank';
        }

        if (str_contains($value, 'ví')) {
            return 'ewallet';
        }

        return 'cash';
    }
}
