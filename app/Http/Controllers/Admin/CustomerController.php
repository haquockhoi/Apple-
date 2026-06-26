<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::latest();

        // Tìm kiếm
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%")
                  ->orWhere('code', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // Filter giới tính
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Filter trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status === 'active' ? 1 : 0);
        }

        // Filter nhóm khách hàng
        if ($request->filled('customer_group')) {
            $query->where('customer_group', $request->customer_group);
        }

// Filter loại khách hàng
        if ($request->filled('customer_type')) {
            $query->where('customer_type', $request->customer_type);
        }

        // Filter ngày tạo khách hàng
        if ($request->filled('created_from')) {
            $query->whereDate('created_at', '>=', $request->created_from);
        }
        if ($request->filled('created_to')) {
            $query->whereDate('created_at', '<=', $request->created_to);
        }

        // Filter sinh nhật (so theo ngày-tháng, bỏ qua năm sinh)
        if ($request->filled('birthday_from') || $request->filled('birthday_to')) {
            $query->whereNotNull('birthday');
            if ($request->filled('birthday_from')) {
                $query->whereRaw("DATE_FORMAT(birthday, '%m-%d') >= ?", [date('m-d', strtotime($request->birthday_from))]);
            }
            if ($request->filled('birthday_to')) {
                $query->whereRaw("DATE_FORMAT(birthday, '%m-%d') <= ?", [date('m-d', strtotime($request->birthday_to))]);
            }
        }

        // Filter ngày giao dịch cuối (dựa trên đơn hàng gần nhất của khách)
        if (($request->filled('transaction_from') || $request->filled('transaction_to')) && Schema::hasTable('orders')) {
            $sub = DB::table('orders')
                ->select('customer_id')
                ->whereNotNull('customer_id')
                ->groupBy('customer_id');

            if ($request->filled('transaction_from')) {
                $sub->havingRaw('DATE(MAX(COALESCE(order_date, created_at))) >= ?', [$request->transaction_from]);
            }
            if ($request->filled('transaction_to')) {
                $sub->havingRaw('DATE(MAX(COALESCE(order_date, created_at))) <= ?', [$request->transaction_to]);
            }

            $query->whereIn('id', $sub->pluck('customer_id'));
        }

        // Filter khu vực giao hàng (tỉnh/TP)
        if ($request->filled('province')) {
            $query->where('province', $request->province);
        }

        // Filter người tạo
        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        $customers = $query->paginate(15)->withQueryString();

        // AJAX response
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'   => true,
                'total'     => $customers->total(),
                'customers' => $customers->map(fn($c) => $this->formatCustomer($c))->values(),
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'last_page'    => $customers->lastPage(),
                    'per_page'     => $customers->perPage(),
                ],
            ]);
        }
$provinces = Customer::whereNotNull('province')
            ->where('province', '!=', '')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');

       $creators = User::orderBy('name')->get();

        $cities = \App\Models\City::orderBy('name')->get(['id', 'name']);
        $wardsByCity = \App\Models\Ward::orderBy('name')->get(['city_id', 'name'])
            ->groupBy('city_id')
            ->map(fn ($g) => $g->pluck('name')->values())
            ->toArray();

        return view('admin.customers.index', compact('customers', 'provinces', 'creators', 'cities', 'wardsByCity'));
    }

    public function create()
    {
        return redirect()->route('admin.customers.index');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCustomer($request);

        if (empty($validated['code'])) {
            $validated['code'] = 'KH-' . strtoupper(Str::random(6));
        }

       $validated['customer_code'] = $validated['code'];
        // Trạng thái điều khiển bằng nút Ngừng/Cho phép — không đụng khi sửa thông tin
        unset($validated['status']);

        if ($request->hasFile('avatar') && Schema::hasColumn('customers', 'avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('customers', 'public');
        } else {
            unset($validated['avatar']);
        }

        $validated = $this->onlyExistingColumns($validated);
      $validated['created_by'] = auth()->id();
        $customer  = Customer::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Tạo khách hàng thành công.',
                'customer' => $this->formatCustomer($customer->fresh()),
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', 'Tạo khách hàng thành công.');
    }

    public function show(Customer $customer)
    {
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return redirect()->route('admin.customers.index');
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $this->validateCustomer($request, $customer);

        if (empty($validated['code'])) {
            $validated['code'] = $customer->code ?: 'KH-' . strtoupper(Str::random(6));
        }

       $validated['customer_code'] = $validated['code'];
        // Trạng thái giờ điều khiển bằng nút Ngừng/Kích hoạt — không đụng khi sửa thông tin
        unset($validated['status']);

        if ($request->hasFile('avatar') && Schema::hasColumn('customers', 'avatar')) {
            if (!empty($customer->avatar) && $customer->avatar !== 'avatar') {
                Storage::disk('public')->delete($customer->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('customers', 'public');
        } else {
            unset($validated['avatar']);
        }

        $validated = $this->onlyExistingColumns($validated);
        $customer->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Cập nhật khách hàng thành công.',
                'customer' => $this->formatCustomer($customer->fresh()),
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', 'Cập nhật khách hàng thành công.');
    }

    public function destroy(Request $request, Customer $customer)
    {
        if (Schema::hasColumn('customers', 'avatar') && !empty($customer->avatar) && $customer->avatar !== 'avatar') {
            Storage::disk('public')->delete($customer->avatar);
        }

        $customer->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Xóa khách hàng thành công.']);
        }

        return redirect()->route('admin.customers.index')->with('success', 'Xóa khách hàng thành công.');
    }

    // ===== Import CSV =====
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Chưa chọn khách hàng nào.'], 422);
        }

        $customers = Customer::whereIn('id', $ids)->get();
        foreach ($customers as $customer) {
            if (Schema::hasColumn('customers', 'avatar') && !empty($customer->avatar) && $customer->avatar !== 'avatar') {
                Storage::disk('public')->delete($customer->avatar);
            }
            $customer->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa ' . $customers->count() . ' khách hàng.',
        ]);
    }

    public function addresses(Customer $customer)
    {
        $list = \App\Models\CustomerAddress::where('customer_id', $customer->id)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'label' => $a->label,
                    'receiver_name' => $a->receiver_name,
                    'phone' => $a->phone,
                    'address' => $a->address,
                    'is_default' => (bool) $a->is_default,
                    'created_at' => $a->created_at ? $a->created_at->format('d/m/Y') : '',
                ];
            });

        return response()->json(['success' => true, 'addresses' => $list]);
    }

    public function storeAddress(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'label' => 'nullable|string|max:255',
            'receiver_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
        ]);
        $data['customer_id'] = $customer->id;
        $data['is_default'] = false;

        \App\Models\CustomerAddress::create($data);

        return response()->json(['success' => true, 'message' => 'Đã thêm địa chỉ.']);
    }

    public function debts(Customer $customer)
    {
        $orders = \App\Models\Order::where('customer_id', $customer->id)
            ->latest()
            ->get()
            ->map(function ($o) {
                $value = $o->total_amount ?? $o->total ?? $o->grand_total ?? $o->final_amount ?? $o->final_total ?? $o->amount ?? 0;
                return [
                    'code' => $o->code,
                    'time' => $o->created_at ? $o->created_at->format('d/m/Y H:i') : '',
                    'type' => 'Bán hàng',
                    'value' => $value,
                    'debt' => $o->debt ?? 0,
                ];
            });

        return response()->json(['success' => true, 'transactions' => $orders]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'import_file.required' => 'Vui lòng chọn file CSV.',
            'import_file.mimes'    => 'Chỉ chấp nhận file .csv hoặc .txt.',
        ]);

        $file     = $request->file('import_file');
        $handle   = fopen($file->getRealPath(), 'r');
        $header   = null;
        $imported = 0;
        $skipped  = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (!$header) {
                $header = array_map('trim', $row);
                continue;
            }

            if (count($header) !== count($row)) {
                $skipped++;
                continue;
            }

            $data = array_combine($header, array_map('trim', $row));

            if (empty($data['name']) || empty($data['phone'])) {
                $skipped++;
                continue;
            }

            if (Customer::where('phone', $data['phone'])->exists()) {
                $skipped++;
                continue;
            }

            Customer::create($this->onlyExistingColumns([
                'name'           => $data['name'],
                'phone'          => $data['phone'],
                'email'          => $data['email'] ?? null,
                'code'           => !empty($data['code']) ? $data['code'] : 'KH-' . strtoupper(Str::random(6)),
                'address'        => $data['address'] ?? null,
                'gender'         => $data['gender'] ?? null,
                'customer_group' => $data['customer_group'] ?? null,
                'note'           => $data['note'] ?? null,
                'status'         => 1,
            ]));

            $imported++;
        }

        fclose($handle);

        $message = "Import thành công {$imported} khách hàng.";
        if ($skipped > 0) {
            $message .= " ({$skipped} dòng bị bỏ qua do trùng SĐT hoặc thiếu dữ liệu)";
        }

        return redirect()->route('admin.customers.index')->with('success', $message);
    }

    // ===== Export Excel =====
    public function export()
    {
        $customers = Customer::latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="khach-hang-' . now()->format('YmdHis') . '.csv"',
        ];

        $callback = function () use ($customers) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

            fputcsv($handle, ['Mã KH', 'Tên', 'Điện thoại', 'Email', 'Giới tính', 'Nhóm KH', 'Địa chỉ', 'Trạng thái', 'Ngày tạo']);

            foreach ($customers as $c) {
                fputcsv($handle, [
                    $c->code,
                    $c->name,
                    $c->phone,
                    $c->email,
                    $c->gender,
                    $c->customer_group,
                    $c->address,
                    $c->status ? 'Đang hoạt động' : 'Ngừng hoạt động',
                    $c->created_at?->format('d/m/Y'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ===== Bật/tắt trạng thái hoạt động =====
    public function toggleStatus(Request $request, Customer $customer)
    {
        $customer->status = ! $customer->status;
        $customer->save();

        $message = $customer->status
            ? 'Đã cho phép khách hàng hoạt động trở lại.'
            : 'Đã ngừng hoạt động khách hàng.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status'  => (bool) $customer->status,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', $message);
    }

    // ===== Helpers =====
    private function validateCustomer(Request $request, ?Customer $customer = null): array
    {
        $id = $customer?->id;

        return $request->validate([
            'code'                   => ['nullable', 'string', 'max:255', 'unique:customers,code,' . $id],
            'name'                   => ['required', 'string', 'max:255'],
            'fullname'               => ['nullable', 'string', 'max:255'],
            'phone'                  => ['required', 'string', 'max:30', 'unique:customers,phone,' . $id],
            'phone_2'                => ['nullable', 'string', 'max:50'],
            'email'                  => ['nullable', 'email', 'max:255'],
            'birthday'               => ['nullable', 'date'],
            'gender'                 => ['nullable', 'string', 'max:20'],
            'facebook'               => ['nullable', 'string', 'max:255'],
            'address'                => ['nullable', 'string'],
            'province'               => ['nullable', 'string', 'max:255'],
            'ward'                   => ['nullable', 'string', 'max:255'],
            'customer_group'         => ['nullable', 'string', 'max:255'],
            'note'                   => ['nullable', 'string'],
            'customer_type'          => ['nullable', 'string', 'max:50'],
            'invoice_buyer_name'     => ['nullable', 'string', 'max:255'],
            'invoice_tax_code'       => ['nullable', 'string', 'max:100'],
            'invoice_address'        => ['nullable', 'string', 'max:1000'],
            'invoice_province'       => ['nullable', 'string', 'max:255'],
            'invoice_ward'           => ['nullable', 'string', 'max:255'],
            'invoice_identity_number'=> ['nullable', 'string', 'max:100'],
            'invoice_passport'       => ['nullable', 'string', 'max:100'],
            'invoice_email'          => ['nullable', 'email', 'max:255'],
            'invoice_phone'          => ['nullable', 'string', 'max:50'],
            'invoice_bank_name'      => ['nullable', 'string', 'max:255'],
            'invoice_bank_account'   => ['nullable', 'string', 'max:255'],
            'avatar'                 => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'                 => ['nullable'],
        ]);
    }

    private function onlyExistingColumns(array $data): array
    {
        $columns = Schema::getColumnListing('customers');
        return collect($data)->only($columns)->toArray();
    }

    private function formatCustomer(Customer $customer): array
    {
        $code = $customer->code ?? $customer->customer_code ?? 'KH' . str_pad($customer->id, 6, '0', STR_PAD_LEFT);

        return [
            'id'                      => $customer->id,
            'code'                    => $code,
            'customer_code'           => $customer->customer_code,
            'name'                    => $customer->name,
            'fullname'                => $customer->fullname,
            'phone'                   => $customer->phone,
            'phone_2'                 => $customer->phone_2,
            'email'                   => $customer->email,
            'birthday'                => $customer->birthday?->format('Y-m-d'),
            'gender'                  => $customer->gender,
            'facebook'                => $customer->facebook,
            'address'                 => $customer->address,
            'province'                => $customer->province,
            'ward'                    => $customer->ward,
            'customer_group'          => $customer->customer_group,
            'note'                    => $customer->note,
            'customer_type'           => $customer->customer_type,
            'invoice_buyer_name'      => $customer->invoice_buyer_name,
            'invoice_tax_code'        => $customer->invoice_tax_code,
            'invoice_address'         => $customer->invoice_address,
            'invoice_province'        => $customer->invoice_province,
            'invoice_ward'            => $customer->invoice_ward,
            'invoice_identity_number' => $customer->invoice_identity_number,
            'invoice_passport'        => $customer->invoice_passport,
            'invoice_email'           => $customer->invoice_email,
            'invoice_phone'           => $customer->invoice_phone,
            'invoice_bank_name'       => $customer->invoice_bank_name,
            'invoice_bank_account'    => $customer->invoice_bank_account,
            'avatar'                  => $customer->avatar,
            'avatar_url'              => (!empty($customer->avatar) && $customer->avatar !== 'avatar')
                                          ? asset('storage/' . $customer->avatar)
                                          : null,
            'status'                  => (bool) $customer->status,
            'created_at'              => $customer->created_at?->format('d/m/Y'),
            'update_url'              => route('admin.customers.update', $customer),
            'delete_url'              => route('admin.customers.destroy', $customer),
        ];
    }
}