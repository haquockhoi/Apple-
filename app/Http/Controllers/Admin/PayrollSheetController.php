<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeSalary;
use App\Models\SalarySheet;
use App\Models\SalarySheetItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollSheetController extends Controller
{
    public function index(Request $request)
    {
        $query = SalarySheet::query()->latest();

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }

        if ($request->filled('pay_cycle') && $request->pay_cycle !== 'all') {
            $query->where('pay_cycle', $request->pay_cycle);
        }

        $statuses = $request->input('status', ['creating', 'draft', 'locked']);
        if (is_string($statuses)) {
            $statuses = [$statuses];
        }
        if (!empty($statuses) && !in_array('all', $statuses, true)) {
            $query->whereIn('status', $statuses);
        }

    $perPage = (int) $request->input('per_page', 15);
$perPage = in_array($perPage, [10, 15, 20, 30, 50, 100]) ? $perPage : 15;

$sheets = $query->paginate($perPage)->withQueryString();

        return view('admin.payroll-sheets.index', compact('sheets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pay_cycle' => 'required|in:monthly,custom',
            'work_from' => 'required|date',
            'work_to' => 'required|date|after_or_equal:work_from',
            'scope' => 'required|in:all,custom',
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'integer|exists:employees,id',
        ]);

        return DB::transaction(function () use ($data) {
            $from = Carbon::parse($data['work_from'])->startOfDay();
            $to = Carbon::parse($data['work_to'])->startOfDay();

            $sheet = SalarySheet::create([
                'code' => $this->nextCode(),
                'name' => 'Bảng lương tháng ' . $from->format('n/Y'),
                'pay_cycle' => $data['pay_cycle'],
                'work_from' => $from->toDateString(),
                'work_to' => $to->toDateString(),
                'scope' => $data['scope'],
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            $employeeQuery = Employee::query()->orderBy('name');
            if ($data['scope'] === 'custom' && !empty($data['employee_ids'])) {
                $employeeQuery->whereIn('id', $data['employee_ids']);
            }

            $salaries = EmployeeSalary::all()->keyBy('employee_id');

            foreach ($employeeQuery->get() as $employee) {
                $salary = $salaries->get($employee->id);
                $mainSalary = (float) ($salary->main_salary ?? $employee->salary ?? 0);

                SalarySheetItem::create([
                    'salary_sheet_id' => $sheet->id,
                    'employee_id' => $employee->id,
                    'main_salary' => $mainSalary,
                    'overtime' => 0,
                    'commission' => 0,
                    'allowance' => 0,
                    'bonus' => 0,
                    'deduction' => 0,
                    'total_income' => $mainSalary,
                    'net_salary' => $mainSalary,
                ]);
            }

            $this->recalculate($sheet);

            return response()->json([
                'ok' => true,
                'message' => 'Đã tạo bảng tính lương',
                'redirect' => route('admin.payroll-sheets.edit', $sheet),
            ]);
        });
    }

    public function edit(SalarySheet $sheet)
    {
        $sheet->load(['items.employee']);
        return view('admin.payroll-sheets.edit', compact('sheet'));
    }

    public function update(Request $request, SalarySheet $sheet)
    {
        if ($sheet->status === 'cancelled' || $sheet->status === 'locked') {
            return response()->json(['ok' => false, 'message' => 'Bảng lương không được phép cập nhật'], 422);
        }

        $data = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|exists:salary_sheet_items,id',
            'items.*.main_salary' => 'nullable|numeric|min:0',
            'items.*.overtime' => 'nullable|numeric|min:0',
            'items.*.commission' => 'nullable|numeric|min:0',
            'items.*.allowance' => 'nullable|numeric|min:0',
            'items.*.bonus' => 'nullable|numeric|min:0',
            'items.*.deduction' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($data, $sheet) {
            foreach ($data['items'] as $row) {
                $item = SalarySheetItem::where('salary_sheet_id', $sheet->id)->findOrFail($row['id']);

                $main = (float) ($row['main_salary'] ?? 0);
                $overtime = (float) ($row['overtime'] ?? 0);
                $commission = (float) ($row['commission'] ?? 0);
                $allowance = (float) ($row['allowance'] ?? 0);
                $bonus = (float) ($row['bonus'] ?? 0);
                $deduction = (float) ($row['deduction'] ?? 0);

                $totalIncome = $main + $overtime + $commission + $allowance + $bonus;
                $netSalary = max(0, $totalIncome - $deduction);

                $item->update([
                    'main_salary' => $main,
                    'overtime' => $overtime,
                    'commission' => $commission,
                    'allowance' => $allowance,
                    'bonus' => $bonus,
                    'deduction' => $deduction,
                    'total_income' => $totalIncome,
                    'net_salary' => $netSalary,
                ]);
            }

            $this->recalculate($sheet);
        });

        return response()->json(['ok' => true, 'message' => 'Đã lưu bảng lương']);
    }

    public function lock(SalarySheet $sheet)
    {
        $sheet->status = 'locked';
        $sheet->locked_by = auth()->id();
        $sheet->locked_at = now();
        $sheet->save();

        return response()->json(['ok' => true, 'message' => 'Đã chốt lương']);
    }

    public function pay(SalarySheet $sheet)
    {
        $sheet->paid_amount = $sheet->total_salary;
        $sheet->status = 'paid';
        $sheet->save();

        return response()->json(['ok' => true, 'message' => 'Đã thanh toán lương']);
    }

    public function cancel(SalarySheet $sheet)
    {
        $sheet->status = 'cancelled';
        $sheet->cancelled_at = now();
        $sheet->save();

        return response()->json(['ok' => true, 'message' => 'Đã hủy bảng lương']);
    }

    public function export(SalarySheet $sheet)
    {
        $sheet->load(['items.employee']);

        $filename = 'BangLuong_' . $sheet->code . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($sheet) {
            echo "\xEF\xBB\xBF";
            $out = fopen('php://output', 'w');
            fputcsv($out, ['STT', 'Tên nhân viên', 'Mã NV', 'Lương chính', 'Làm thêm', 'Hoa hồng', 'Phụ cấp', 'Thưởng', 'Giảm trừ', 'Lương thực nhận']);
            foreach ($sheet->items as $i => $item) {
                fputcsv($out, [
                    $i + 1,
                    $item->employee->name ?? '',
                    $item->employee->code ?? '',
                    $item->main_salary,
                    $item->overtime,
                    $item->commission,
                    $item->allowance,
                    $item->bonus,
                    $item->deduction,
                    $item->net_salary,
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }

    private function nextCode(): string
    {
        $next = (int) SalarySheet::max('id') + 1;
        return 'BL' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    private function recalculate(SalarySheet $sheet): void
    {
        $total = SalarySheetItem::where('salary_sheet_id', $sheet->id)->sum('net_salary');
        $sheet->total_salary = $total;
        $sheet->save();
    }

    public function exportAll(Request $request)
{
    $sheets = SalarySheet::query()
        ->latest()
        ->get();

    $filename = 'DanhSachBangLuong_' . now()->format('Ymd-His') . '.csv';

    return response()->stream(function () use ($sheets) {
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');

        fputcsv($out, [
            'Mã',
            'Tên',
            'Kỳ hạn trả',
            'Kỳ làm việc',
            'Tổng lương',
            'Đã trả nhân viên',
            'Còn cần trả',
            'Trạng thái'
        ]);

        foreach ($sheets as $sheet) {
            fputcsv($out, [
                $sheet->code,
                $sheet->name,
                $sheet->pay_cycle === 'monthly' ? 'Hàng tháng' : 'Tùy chọn',
                $sheet->work_from->format('d/m/Y') . ' - ' . $sheet->work_to->format('d/m/Y'),
                $sheet->total_salary,
                $sheet->paid_amount,
                $sheet->total_salary - $sheet->paid_amount,
                $sheet->status,
            ]);
        }

        fclose($out);
    }, 200, [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ]);
}
}
