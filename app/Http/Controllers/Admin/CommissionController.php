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
        $codeQ = trim((string) $request->input('code_q', ''));
        $nameQ = trim((string) $request->input('name_q', ''));
        $categoryId = $request->input('category_id');
        $department = trim((string) $request->input('department', ''));

        if (!in_array($viewMode, ['product', 'employee'], true)) {
            $viewMode = 'product';
        }

        $rules = CommissionRule::latest()->get();

        $activeRule = $ruleId
            ? CommissionRule::with('items')->find($ruleId)
            : $rules->first();

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        $categoryProducts = Product::query()
            ->whereNotNull('category_id')
            ->orderBy('name')
            ->get([
                'id',
                'category_id',
                'code',
                'name',
            ])
            ->groupBy(
                fn ($product) => (int) $product->category_id
            );

        $departments = Employee::query()
            ->whereNotNull('department')
            ->where('department', '<>', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $categoryIds = collect();

        if ($categoryId) {
            $categoryIds = collect([(int) $categoryId]);

            do {
                $children = $categories
                    ->filter(function ($category) use ($categoryIds) {
                        return $categoryIds->contains(
                            (int) ($category->parent_id ?? 0)
                        );
                    })
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->diff($categoryIds)
                    ->values();

                $categoryIds = $categoryIds
                    ->merge($children)
                    ->unique()
                    ->values();
            } while ($children->isNotEmpty());
        }

        if ($viewMode === 'employee') {
            $rows = Employee::query()
                ->when($q, function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('name', 'like', "%{$q}%")
                            ->orWhere('code', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                    });
                })
                ->when(
                    $department,
                    fn ($query) => $query->where(
                        'department',
                        $department
                    )
                )
                ->orderBy('name')
                ->paginate(5000)
                ->withQueryString();
        } else {
            $rows = Product::query()
                ->when(
                    $codeQ,
                    fn ($query) => $query->where(
                        'code',
                        'like',
                        "%{$codeQ}%"
                    )
                )
                ->when(
                    $nameQ,
                    fn ($query) => $query->where(
                        'name',
                        'like',
                        "%{$nameQ}%"
                    )
                )
                ->when(
                    $categoryId,
                    fn ($query) => $query->whereIn(
                        'category_id',
                        $categoryIds->all()
                    )
                )
                ->orderBy('name')
                ->paginate(5000)
                ->withQueryString();
        }

        $commissionMap = collect();

        if ($activeRule) {
            $key = $viewMode === 'employee'
                ? 'employee_id'
                : 'product_id';

            $commissionMap = $activeRule->items->keyBy($key);
        }

        return view('admin.commissions.index', compact(
            'viewMode',
            'rules',
            'activeRule',
            'categories',
            'categoryProducts',
            'departments',
            'department',
            'rows',
            'commissionMap',
            'q',
            'codeQ',
            'nameQ',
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

    public function saveItems(
        Request $request,
        CommissionRule $rule
    ) {
        $data = $request->validate([
            'view' => 'required|in:product,employee',
            'items' => 'required|array',
            'items.*.id' => 'required|integer',
            'items.*.commission_percent' =>
                'nullable|numeric|min:0',
            'items.*.commission_amount' =>
                'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($data, $rule) {
            foreach ($data['items'] as $row) {
                $attrs = [
                    'commission_rule_id' => $rule->id,
                    $data['view'] === 'employee'
                        ? 'employee_id'
                        : 'product_id' => $row['id'],
                ];

                $rule->items()->updateOrCreate($attrs, [
                    'commission_percent' =>
                        $row['commission_percent'] ?? 0,
                    'commission_amount' =>
                        $row['commission_amount'] ?? 0,
                ]);
            }
        });

        return response()->json([
            'ok' => true,
            'message' => 'Đã lưu bảng hoa hồng',
        ]);
    }

    public function export(Request $request)
    {
        $viewMode = $request->input('view', 'product');

        $rule = CommissionRule::with('items')
            ->find($request->input('rule_id'));

        $filename = 'BangHoaHong_'
            . now()->format('Ymd-His')
            . '.csv';

        return response()->stream(
            function () use ($viewMode, $rule) {
                echo "\xEF\xBB\xBF";

                $out = fopen('php://output', 'w');

                if ($viewMode === 'employee') {
                    fputcsv($out, [
                        'Loại hình',
                        'Mã nhân viên',
                        'Tên nhân viên',
                        'Phòng ban',
                        'Bảng hoa hồng áp dụng',
                        '% hoa hồng',
                        'Hoa hồng cố định',
                    ]);

                    $items = $rule
                        ? $rule->items->keyBy('employee_id')
                        : collect();

                    foreach (
                        Employee::orderBy('name')->get()
                        as $employee
                    ) {
                        $item = $items->get($employee->id);

                        fputcsv($out, [
                            'Nhân viên áp dụng',
                            $employee->code,
                            $employee->name,
                            $employee->department,
                            $rule->name ?? '',
                            $item->commission_percent ?? 0,
                            $item->commission_amount ?? 0,
                        ]);
                    }
                } else {
                    fputcsv($out, [
                        'Mã hàng',
                        'Tên hàng',
                        'Đơn vị tính',
                        'Giá bán chung',
                        'Giá vốn',
                        'Lợi nhuận tạm tính',
                        '% hoa hồng',
                        'Hoa hồng cố định',
                    ]);

                    $items = $rule
                        ? $rule->items->keyBy('product_id')
                        : collect();

                    foreach (
                        Product::orderBy('name')->get()
                        as $product
                    ) {
                        $item = $items->get($product->id);
                        $sell = (float) (
                            $product->selling_price ?? 0
                        );
                        $cost = (float) (
                            $product->import_price ?? 0
                        );

                        fputcsv($out, [
                            $product->code,
                            $product->name,
                            $product->unit,
                            $sell,
                            $cost,
                            $sell - $cost,
                            $item->commission_percent ?? 0,
                            $item->commission_amount ?? 0,
                        ]);
                    }
                }

                fclose($out);
            },
            200,
            [
                'Content-Type' =>
                    'text/csv; charset=UTF-8',
                'Content-Disposition' =>
                    "attachment; filename=\"{$filename}\"",
            ]
        );
    }

    public function importPage()
    {
        return response()->json([
            'ok' => true,
            'message' =>
                'Chức năng import sẽ được nối xử lý file ở bước sau',
        ]);
    }
}
