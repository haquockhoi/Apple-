<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CommissionRule;
use App\Models\Employee;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $viewMode = $request->input('view', 'product');
        $ruleId = $request->input('rule_id');
        $q = trim((string) $request->input('q', ''));
        $categoryId = $request->input('category_id');

        $rules = CommissionRule::latest()->get();
        $activeRule = $ruleId
            ? CommissionRule::with('items')->find($ruleId)
            : $rules->first();

        $categories = Category::query()->orderBy('name')->get();

        if ($viewMode === 'employee') {
            $rows = Employee::query()
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name', 'like', "%{$q}%")
                            ->orWhere('code', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                    });
                })
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString();
        } else {
            $rows = Product::query()
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name', 'like', "%{$q}%")
                            ->orWhere('code', 'like', "%{$q}%");
                    });
                })
                ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString();
        }

        $commissionMap = collect();
        if ($activeRule) {
            $key = $viewMode === 'employee' ? 'employee_id' : 'product_id';
            $commissionMap = $activeRule->items->keyBy($key);
        }

        return view('admin.commissions.index', compact(
            'viewMode',
            'rules',
            'activeRule',
            'categories',
            'rows',
            'commissionMap',
            'q',
            'categoryId'
        ));
    }

    public function storeRule(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'scope' => 'required|in:all,branch',
            'branch_name' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $rule = CommissionRule::create($data);

        return response()->json([
            'ok' => true,
            'message' => 'Đã tạo điều kiện hoa hồng',
            'rule_id' => $rule->id,
        ]);
    }

    public function saveItems(Request $request, CommissionRule $rule)
    {
        $data = $request->validate([
            'view' => 'required|in:product,employee',
            'items' => 'required|array',
            'items.*.id' => 'required|integer',
            'items.*.commission_percent' => 'nullable|numeric|min:0',
            'items.*.commission_amount' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($data, $rule) {
            foreach ($data['items'] as $row) {
                $attrs = [
                    'commission_rule_id' => $rule->id,
                    $data['view'] === 'employee' ? 'employee_id' : 'product_id' => $row['id'],
                ];

                $rule->items()->updateOrCreate($attrs, [
                    'commission_percent' => $row['commission_percent'] ?? 0,
                    'commission_amount' => $row['commission_amount'] ?? 0,
                ]);
            }
        });

        return response()->json(['ok' => true, 'message' => 'Đã lưu bảng hoa hồng']);
    }

    public function export(Request $request)
    {
        $viewMode = $request->input('view', 'product');
        $rule = CommissionRule::with('items')->find($request->input('rule_id'));

        $filename = 'BangHoaHong_' . now()->format('Ymd-His') . '.csv';

        return response()->stream(function () use ($viewMode, $rule) {
            echo "\xEF\xBB\xBF";
            $out = fopen('php://output', 'w');

            if ($viewMode === 'employee') {
                fputcsv($out, ['Loại hình', 'Mã nhân viên', 'Tên nhân viên', 'Phòng ban', 'Bảng hoa hồng áp dụng', '% hoa hồng', 'Hoa hồng cố định']);
                $items = $rule ? $rule->items->keyBy('employee_id') : collect();
                foreach (Employee::orderBy('name')->get() as $e) {
                    $item = $items->get($e->id);
                    fputcsv($out, [
                        'Nhân viên áp dụng',
                        $e->code,
                        $e->name,
                        $e->department,
                        $rule->name ?? '',
                        $item->commission_percent ?? 0,
                        $item->commission_amount ?? 0,
                    ]);
                }
            } else {
                fputcsv($out, ['Mã hàng', 'Tên hàng', 'Đơn vị tính', 'Giá bán chung', 'Giá vốn', 'Lợi nhuận tạm tính', '% hoa hồng', 'Hoa hồng cố định']);
                $items = $rule ? $rule->items->keyBy('product_id') : collect();
                foreach (Product::orderBy('name')->get() as $p) {
                    $item = $items->get($p->id);
                    $sell = (float) ($p->selling_price ?? 0);
                    $cost = (float) ($p->import_price ?? 0);
                    fputcsv($out, [
                        $p->code,
                        $p->name,
                        $p->unit,
                        $sell,
                        $cost,
                        $sell - $cost,
                        $item->commission_percent ?? 0,
                        $item->commission_amount ?? 0,
                    ]);
                }
            }

            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    public function importPage()
    {
        return response()->json(['ok' => true, 'message' => 'Chức năng import sẽ được nối xử lý file ở bước sau']);
    }
}
