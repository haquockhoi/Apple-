<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\WorkShift;
use App\Models\WorkSchedule;
use App\Models\AttendanceSetting;
use App\Models\EmployeeSalary;
use App\Models\PayrollPeriod;
use App\Models\TimekeepingSetting;
use App\Models\PayrollSetting;
use App\Models\SalaryTemplate;
use App\Models\SalaryAllowance;
use App\Models\SalaryDeduction;
use App\Models\WorkBranch;
use App\Models\Holiday;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class EmployeeSetupController extends Controller
{
    public function index()
    {
        $employeeCount  = Employee::count();
        $shiftCount     = WorkShift::count();
        $scheduledCount = WorkSchedule::distinct('employee_id')->count('employee_id');
        $salaryCount    = EmployeeSalary::count();
        $payrollCount   = PayrollPeriod::count();

        $attendance     = AttendanceSetting::first();
        $attendanceDone = $attendance && ($attendance->zalo_enabled || $attendance->fingerprint_enabled || $attendance->auto_enabled);

        $linkedUserIds = Employee::whereNotNull('user_id')->pluck('user_id');
        $accounts = User::whereIn('role', ['admin', 'staff'])
            ->whereNotIn('id', $linkedUserIds)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone', 'username']);

        $shifts = WorkShift::orderBy('start_time')->get();
        $employees = Employee::orderBy('name')->get(['id', 'code', 'name']);
        $salaries = EmployeeSalary::all()->keyBy('employee_id');

        return view('admin.employee-setup.index', compact(
            'employeeCount', 'shiftCount', 'scheduledCount',
            'salaryCount', 'payrollCount', 'attendanceDone', 'accounts', 'shifts', 'employees', 'attendance', 'salaries'
        ));
    }

    public function storeEmployees(Request $request)
    {
        $data = $request->validate([
            'employees' => 'required|array|min:1',
            'employees.*.name' => 'required|string|max:255',
            'employees.*.phone' => 'nullable|string|max:30',
            'employees.*.user_id' => 'nullable|exists:users,id',
        ]);

        $last = Employee::where('code', 'like', 'NV%')
            ->orderByRaw('CAST(SUBSTR(code, 3) AS INTEGER) DESC')
            ->value('code');
        $num = $last ? (int) substr($last, 2) : 0;

        $created = 0;
        foreach ($data['employees'] as $emp) {
            $num++;
            Employee::create([
                'code' => 'NV' . str_pad((string) $num, 6, '0', STR_PAD_LEFT),
                'name' => $emp['name'],
                'phone' => $emp['phone'] ?? null,
                'user_id' => $emp['user_id'] ?? null,
                'status' => true,
            ]);
            $created++;
        }

        return response()->json(['ok' => true, 'message' => 'Đã thêm ' . $created . ' nhân viên']);
    }

    public function storePayroll(Request $request)
    {
        $data = $request->validate([
            'start_day' => 'required|integer|min:1|max:28',
            'pay_cycle' => 'required|in:monthly,custom',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
        ]);

        $start = Carbon::parse($data['period_start'])->startOfDay();
        $end = Carbon::parse($data['period_end'])->startOfDay();
        $name = 'Bảng lương ' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y');

        PayrollPeriod::create([
            'name' => $name,
            'start_day' => (int) $data['start_day'],
            'pay_cycle' => $data['pay_cycle'],
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'status' => 'draft',
        ]);

        return response()->json(['ok' => true, 'message' => 'Đã tạo bảng lương: ' . $name]);
    }

    public function attendanceConfig()
    {
        $timekeeping = TimekeepingSetting::first();
        $shiftCount = WorkShift::count();

        return view('admin.employee-setup.attendance', compact('timekeeping', 'shiftCount'));
    }
    public function timesheetPage()
{
    return view('admin.employee-setup.timesheet');
}

    public function storeTimekeeping(Request $request)
    {
        $request->validate([
            'standard_minutes' => 'required|integer|min:0|max:1440',
            'half_day_max_minutes' => 'integer|min:0|max:1440',
            'half_day_min_minutes' => 'integer|min:0|max:1440',
            'late_minutes' => 'integer|min:0|max:1440',
            'early_minutes' => 'integer|min:0|max:1440',
            'ot_before_minutes' => 'integer|min:0|max:1440',
            'ot_after_minutes' => 'integer|min:0|max:1440',
        ]);

        $setting = TimekeepingSetting::first() ?? new TimekeepingSetting();
        $setting->fill([
            'standard_minutes' => (int) $request->input('standard_minutes'),
            'half_day_enabled' => $request->boolean('half_day_enabled'),
            'half_day_max_minutes' => (int) $request->input('half_day_max_minutes', 0),
            'half_day_min_minutes' => (int) $request->input('half_day_min_minutes', 0),
            'half_day_record_late' => $request->boolean('half_day_record_late'),
            'late_enabled' => $request->boolean('late_enabled'),
            'late_minutes' => (int) $request->input('late_minutes', 0),
            'early_enabled' => $request->boolean('early_enabled'),
            'early_minutes' => (int) $request->input('early_minutes', 0),
            'ot_before_enabled' => $request->boolean('ot_before_enabled'),
            'ot_before_minutes' => (int) $request->input('ot_before_minutes', 0),
            'ot_after_enabled' => $request->boolean('ot_after_enabled'),
            'ot_after_minutes' => (int) $request->input('ot_after_minutes', 0),
            'single_inout_enabled' => $request->boolean('single_inout_enabled'),
            'auto_checkin' => $request->boolean('auto_checkin'),
            'checkin_no_schedule' => $request->boolean('checkin_no_schedule'),
        ]);
        $setting->save();

        return response()->json(['ok' => true, 'message' => 'Đã lưu thiết lập chấm công']);
    }

    public function shiftList()
    {
        $shifts = WorkShift::orderBy('start_time')->get();
        return view('admin.employee-setup.shifts', compact('shifts'));
    }

    public function storeShiftItem(Request $request)
    {
        $data = $this->validateShift($request);
        WorkShift::create([
            'name' => $data['name'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'total_hours' => $this->calcShiftHours($data['start_time'], $data['end_time']),
            'checkin_start' => $data['checkin_start'] ?? null,
            'checkin_end' => $data['checkin_end'] ?? null,
            'is_active' => true,
        ]);
        return response()->json(['ok' => true, 'message' => 'Đã thêm ca làm việc']);
    }

    public function updateShiftItem(Request $request, $shift)
    {
        $data = $this->validateShift($request);
        $s = WorkShift::findOrFail($shift);
        $s->update([
            'name' => $data['name'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'total_hours' => $this->calcShiftHours($data['start_time'], $data['end_time']),
            'checkin_start' => $data['checkin_start'] ?? null,
            'checkin_end' => $data['checkin_end'] ?? null,
        ]);
        return response()->json(['ok' => true, 'message' => 'Đã cập nhật ca làm việc']);
    }

    public function toggleShiftItem($shift)
    {
        $s = WorkShift::findOrFail($shift);
        $s->is_active = !$s->is_active;
        $s->save();
        return response()->json(['ok' => true, 'is_active' => $s->is_active]);
    }

    public function destroyShiftItem($shift)
    {
        WorkShift::where('id', $shift)->delete();
        return response()->json(['ok' => true, 'message' => 'Đã xóa ca làm việc']);
    }

    private function validateShift(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|string',
            'end_time' => 'required|string',
            'checkin_start' => 'nullable|string',
            'checkin_end' => 'nullable|string',
        ]);
    }

    public function salaryConfig()
    {
        $payroll = PayrollSetting::first();
        $templateCount = SalaryTemplate::count();
        $allowanceCount = SalaryAllowance::count();
        $deductionCount = SalaryDeduction::count();

        return view('admin.employee-setup.salary-config', compact('payroll', 'templateCount', 'allowanceCount', 'deductionCount'));
    }

    public function storePayrollSetting(Request $request)
    {
        $request->validate([
            'pay_start_day' => 'required|integer|min:1|max:28',
            'revenue_basis' => 'required|in:after_discount,actual',
        ]);

        $s = PayrollSetting::first() ?? new PayrollSetting();
        $s->fill([
            'pay_start_day' => (int) $request->input('pay_start_day'),
            'auto_create' => $request->boolean('auto_create'),
            'auto_update' => $request->boolean('auto_update'),
            'revenue_basis' => $request->input('revenue_basis'),
        ]);
        $s->save();

        return response()->json(['ok' => true, 'message' => 'Đã lưu thiết lập tính lương']);
    }

    public function allowanceList()
    {
        $allowances = SalaryAllowance::orderBy('id')->get();
        return view('admin.employee-setup.allowances', compact('allowances'));
    }

    public function storeAllowance(Request $request)
    {
        SalaryAllowance::create($this->validateAllowance($request));
        return response()->json(['ok' => true, 'message' => 'Đã thêm phụ cấp']);
    }

    public function updateAllowance(Request $request, $allowance)
    {
        SalaryAllowance::findOrFail($allowance)->update($this->validateAllowance($request));
        return response()->json(['ok' => true, 'message' => 'Đã cập nhật phụ cấp']);
    }

    public function destroyAllowance($allowance)
    {
        SalaryAllowance::where('id', $allowance)->delete();
        return response()->json(['ok' => true, 'message' => 'Đã xóa phụ cấp']);
    }

    private function validateAllowance(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed_daily,fixed_monthly,monthly_standard_day',
            'amount' => 'nullable|numeric|min:0',
            'amount_type' => 'required|in:vnd,percent',
        ]);
    }

    public function deductionList()
    {
        $deductions = SalaryDeduction::orderBy('id')->get();
        return view('admin.employee-setup.deductions', compact('deductions'));
    }

    public function storeDeduction(Request $request)
    {
        SalaryDeduction::create($this->validateDeduction($request));
        return response()->json(['ok' => true, 'message' => 'Đã thêm giảm trừ']);
    }

    public function updateDeduction(Request $request, $deduction)
    {
        SalaryDeduction::findOrFail($deduction)->update($this->validateDeduction($request));
        return response()->json(['ok' => true, 'message' => 'Đã cập nhật giảm trừ']);
    }

    public function destroyDeduction($deduction)
    {
        SalaryDeduction::where('id', $deduction)->delete();
        return response()->json(['ok' => true, 'message' => 'Đã xóa giảm trừ']);
    }

    private function validateDeduction(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:late,early,fixed',
            'condition' => 'required|in:count,block,salary_coef',
            'block_minutes' => 'nullable|integer|min:1',
            'amount' => 'nullable|numeric|min:0',
        ]);
    }

    public function templateList()
    {
        $templates = SalaryTemplate::orderBy('id')->get();
        $allowances = SalaryAllowance::orderBy('name')->get(['id', 'name', 'type', 'amount', 'amount_type']);
        $deductions = SalaryDeduction::orderBy('name')->get(['id', 'name', 'type', 'condition', 'amount']);
        return view('admin.employee-setup.templates', compact('templates', 'allowances', 'deductions'));
    }

    public function storeTemplate(Request $request)
    {
        SalaryTemplate::create($this->validateTemplate($request));
        return response()->json(['ok' => true, 'message' => 'Đã thêm mẫu lương']);
    }

    public function updateTemplate(Request $request, $template)
    {
        SalaryTemplate::findOrFail($template)->update($this->validateTemplate($request));
        return response()->json(['ok' => true, 'message' => 'Đã cập nhật mẫu lương']);
    }

    public function destroyTemplate($template)
    {
        SalaryTemplate::where('id', $template)->delete();
        return response()->json(['ok' => true, 'message' => 'Đã xóa mẫu lương']);
    }

    private function validateTemplate(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        return [
            'name' => $request->input('name'),
            'has_bonus' => $request->boolean('has_bonus'),
            'has_commission' => $request->boolean('has_commission'),
            'has_allowance' => $request->boolean('has_allowance'),
            'has_deduction' => $request->boolean('has_deduction'),
            'config' => $request->input('config', []),
        ];
    }

    public function workdaysConfig()
    {
        $branches = WorkBranch::orderBy('id')->get();
        $holidays = Holiday::orderBy('start_date')->get();
        return view('admin.employee-setup.workdays', compact('branches', 'holidays'));
    }

    public function updateBranchDays(Request $request, $branch)
    {
        $data = $request->validate([
            'working_days' => 'array',
            'working_days.*' => 'integer|min:1|max:7',
        ]);
        $b = WorkBranch::findOrFail($branch);
        $b->working_days = $data['working_days'] ?? [];
        $b->save();
        return response()->json(['ok' => true, 'message' => 'Đã cập nhật ngày làm việc']);
    }

    public function storeHoliday(Request $request)
    {
        Holiday::create($this->validateHoliday($request));
        return response()->json(['ok' => true, 'message' => 'Đã thêm kỳ lễ tết']);
    }

    public function updateHoliday(Request $request, $holiday)
    {
        Holiday::findOrFail($holiday)->update($this->validateHoliday($request));
        return response()->json(['ok' => true, 'message' => 'Đã cập nhật kỳ lễ tết']);
    }

    public function destroyHoliday($holiday)
    {
        Holiday::where('id', $holiday)->delete();
        return response()->json(['ok' => true, 'message' => 'Đã xóa kỳ lễ tết']);
    }

    private function validateHoliday(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'bonus_amount' => 'nullable|numeric|min:0',
        ]);
        return [
            'name' => $request->input('name'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'bonus_enabled' => $request->boolean('bonus_enabled'),
            'bonus_amount' => (int) $request->input('bonus_amount', 0),
        ];
    }

    public function zaloConfig()
    {
        $attendance = AttendanceSetting::first();
        return view('admin.employee-setup.zalo', compact('attendance'));
    }

    public function storeZalo(Request $request)
    {
        $setting = AttendanceSetting::first() ?? new AttendanceSetting();
        $setting->zalo_enabled = $request->boolean('zalo_enabled');
        $setting->zalo_allow_attendance = $request->boolean('zalo_allow_attendance');
        $setting->zalo_allow_salary = $request->boolean('zalo_allow_salary');
        $setting->save();
        return response()->json(['ok' => true, 'message' => 'Đã lưu Zalo mini app']);
    }

    public function deviceConfig()
    {
        return view('admin.employee-setup.device');
    }

    public function storeAccount(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|email|max:255|unique:users,email',
            'username' => 'nullable|string|max:255|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'role_label' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'],
            'username' => $data['username'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'staff',
        ]);

        $label = $user->username ?: $user->name;
        if ($user->username && $user->name) {
            $label = $user->username . ' — ' . $user->name;
        } elseif ($user->email) {
            $label = $user->name . ' — ' . $user->email;
        }

        return response()->json([
            'ok' => true,
            'message' => 'Đã tạo tài khoản ' . $user->name,
            'account' => [
                'id' => $user->id,
                'label' => $label,
                'name' => $user->name,
                'username' => $user->username,
            ],
        ]);
    }

    public function storeShifts(Request $request)
    {
        $data = $request->validate([
            'shifts' => 'required|array|min:1',
            'shifts.*.name' => 'required|string|max:255',
            'shifts.*.start_time' => 'required|string',
            'shifts.*.end_time' => 'required|string',
        ]);

        $created = 0;
        foreach ($data['shifts'] as $s) {
            WorkShift::create([
                'name' => $s['name'],
                'start_time' => $s['start_time'],
                'end_time' => $s['end_time'],
                'total_hours' => $this->calcShiftHours($s['start_time'], $s['end_time']),
            ]);
            $created++;
        }

        return response()->json(['ok' => true, 'message' => 'Đã thêm ' . $created . ' ca làm việc']);
    }

    /**
     * Trang "Lịch làm việc" — clone giao diện KiotViet, dữ liệu được nạp qua scheduleData() (AJAX).
     */
    public function scheduleConfig()
    {
        return view('admin.employee-setup.schedule');
    }

    public function scheduleData(Request $request)
    {
        $start = $request->query('week_start')
            ? Carbon::parse($request->query('week_start'))->startOfWeek(Carbon::MONDAY)
            : Carbon::now()->startOfWeek(Carbon::MONDAY);
        $end = $start->copy()->addDays(6);

        $labels = ['Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy', 'Chủ nhật'];
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $start->copy()->addDays($i);
            $days[] = ['date' => $d->toDateString(), 'day' => $d->day, 'label' => $labels[$i], 'today' => $d->isToday()];
        }

        $shifts = WorkShift::where('is_active', true)->orderBy('start_time')->get()->map(function ($s) {
            return [
                'id' => $s->id,
                'name' => $s->name,
                'start' => substr($s->start_time, 0, 5),
                'end' => substr($s->end_time, 0, 5),
                'total_hours' => (float) $s->total_hours,
            ];
        });

        $cells = [];
        $hoursByEmployee = [];
        $schedules = WorkSchedule::with(['employee:id,name', 'shift:id,total_hours'])
            ->whereBetween('work_date', [
                $start->copy()->startOfDay()->format('Y-m-d H:i:s'),
                $end->copy()->endOfDay()->format('Y-m-d H:i:s'),
            ])
            ->get();
        foreach ($schedules as $sc) {
            $key = $sc->work_shift_id . '_' . Carbon::parse($sc->work_date)->toDateString();
            $cells[$key][] = ['id' => $sc->id, 'employee_id' => $sc->employee_id, 'name' => $sc->employee->name ?? '—'];

            $hours = $sc->shift->total_hours ?? 0;
            $hoursByEmployee[$sc->employee_id] = ($hoursByEmployee[$sc->employee_id] ?? 0) + (float) $hours;
        }

        // Lương dự kiến trong tuần = (Lương tháng ÷ Công chuẩn/tháng) × Tổng công đã làm trong tuần
        // Mỗi ca quy đổi ra công theo: số giờ ca ÷ 8 giờ chuẩn/công
        $salaries = EmployeeSalary::all()->keyBy('employee_id');
        $employees = Employee::orderBy('name')->get(['id', 'code', 'name'])->map(function ($e) use ($hoursByEmployee, $salaries) {
            $totalCong = round(($hoursByEmployee[$e->id] ?? 0) / 8, 2);
            $salary = $salaries->get($e->id);
            $configured = (bool) ($salary && $salary->main_salary && $salary->standard_workdays_per_month);
            $expected = $configured
                ? round(((float) $salary->main_salary / (int) $salary->standard_workdays_per_month) * $totalCong)
                : null;

            return [
                'id' => $e->id,
                'code' => $e->code,
                'name' => $e->name,
                'total_cong' => $totalCong,
                'salary_configured' => $configured,
                'expected_salary' => $expected,
            ];
        });

        return response()->json([
            'week_start' => $start->toDateString(),
            'week_label' => 'Tuần ' . $start->weekOfMonth . ' - Th. ' . $start->month . ' ' . $start->year,
            'shifts' => $shifts,
            'days' => $days,
            'cells' => (object) $cells,
            'employees' => $employees,
            'total_expected_salary' => $employees->pluck('expected_salary')->filter()->sum(),
        ]);
    }

    public function storeSchedule(Request $request)
    {
        $data = $request->validate([
            'shift_id' => 'required|exists:work_shifts,id',
            'date' => 'required|date',
            'employee_ids' => 'array',
            'employee_ids.*' => 'integer|exists:employees,id',
            'repeat' => 'boolean',
            'weekdays' => 'array',
            'weekdays.*' => 'integer|min:1|max:7',
            'end_date' => 'nullable|date',
            'repeat_employee_ids' => 'array',
            'repeat_employee_ids.*' => 'integer|exists:employees,id',
            'prevent_overlap' => 'boolean',
        ]);

        $shiftId = $data['shift_id'];
        $date = Carbon::parse($data['date'])->startOfDay();
        $empIds = array_values(array_unique($data['employee_ids'] ?? []));
        $repeatEmpIds = array_values(array_unique($data['repeat_employee_ids'] ?? $empIds));
        $preventOverlap = !empty($data['prevent_overlap']);

        $repeatDates = [];
        if (!empty($data['repeat']) && !empty($repeatEmpIds)) {
            $weekdays = $data['weekdays'] ?? [$date->dayOfWeekIso];
            $endDate = !empty($data['end_date']) ? Carbon::parse($data['end_date']) : $date->copy()->addWeeks(8);
            $cursor = $date->copy()->addDay();
            while ($cursor->lte($endDate)) {
                if (in_array($cursor->dayOfWeekIso, $weekdays)) {
                    $repeatDates[] = $cursor->copy();
                }
                $cursor->addDay();
            }
        }

        if ($preventOverlap && !empty($empIds)) {
            $this->assertScheduleHasNoOverlap($shiftId, $empIds, $date);
        }
        if ($preventOverlap && !empty($repeatEmpIds)) {
            foreach ($repeatDates as $repeatDate) {
                $this->assertScheduleHasNoOverlap($shiftId, $repeatEmpIds, $repeatDate);
            }
        }

        WorkSchedule::where('work_shift_id', $shiftId)
            ->whereDate('work_date', $date->toDateString())
            ->whereNotIn('employee_id', $empIds ?: [0])
            ->delete();

        foreach ($empIds as $eid) {
            $this->ensureScheduleExists($eid, $shiftId, $date);
        }

        foreach ($repeatDates as $repeatDate) {
            foreach ($repeatEmpIds as $eid) {
                $this->ensureScheduleExists($eid, $shiftId, $repeatDate);
            }
        }

        return response()->json(['ok' => true, 'message' => 'Đã lưu lịch làm việc']);
    }


    private function ensureScheduleExists(int $employeeId, int $shiftId, Carbon $date): void
    {
        $dateString = $date->toDateString();

        $query = WorkSchedule::query()
            ->where('employee_id', $employeeId)
            ->where('work_shift_id', $shiftId)
            ->whereDate('work_date', $dateString);

        if ($query->exists()) {
            return;
        }

        try {
            WorkSchedule::create([
                'employee_id' => $employeeId,
                'work_shift_id' => $shiftId,
                'work_date' => $date->copy()->startOfDay(),
            ]);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $exception) {
            // Trường hợp hai yêu cầu lưu gần như đồng thời.
            $alreadyExists = WorkSchedule::query()
                ->where('employee_id', $employeeId)
                ->where('work_shift_id', $shiftId)
                ->whereDate('work_date', $dateString)
                ->exists();

            if (!$alreadyExists) {
                throw $exception;
            }
        }
    }


    private function assertScheduleHasNoOverlap(int $shiftId, array $employeeIds, Carbon $date): void
    {
        $shift = WorkShift::findOrFail($shiftId);
        $candidate = $this->scheduleShiftRange($shift);

        $existing = WorkSchedule::with(['shift:id,name,start_time,end_time', 'employee:id,name'])
            ->whereDate('work_date', $date->toDateString())
            ->whereIn('employee_id', $employeeIds)
            ->where('work_shift_id', '!=', $shiftId)
            ->get();

        foreach ($existing as $schedule) {
            if (!$schedule->shift) {
                continue;
            }

            $current = $this->scheduleShiftRange($schedule->shift);
            if ($candidate['start'] < $current['end'] && $candidate['end'] > $current['start']) {
                $employeeName = $schedule->employee->name ?? ('Nhân viên #' . $schedule->employee_id);
                throw ValidationException::withMessages([
                    'schedule' => $employeeName . ': ca “' . $shift->name . '” bị trùng giờ với ca “' . $schedule->shift->name . '” ngày ' . $date->format('d/m/Y') . '.',
                ]);
            }
        }
    }

    private function scheduleShiftRange(WorkShift $shift): array
    {
        $startParts = array_map('intval', explode(':', (string) $shift->start_time));
        $endParts = array_map('intval', explode(':', (string) $shift->end_time));
        $start = ($startParts[0] ?? 0) * 60 + ($startParts[1] ?? 0);
        $end = ($endParts[0] ?? 0) * 60 + ($endParts[1] ?? 0);

        if ($end <= $start) {
            $end += 24 * 60;
        }

        return ['start' => $start, 'end' => $end];
    }

    public function destroySchedule($schedule)
    {
        WorkSchedule::where('id', $schedule)->delete();
        return response()->json(['ok' => true]);
    }

    public function storeAttendance(Request $request)
    {
        $setting = AttendanceSetting::first() ?? new AttendanceSetting();
        $setting->fill([
            'zalo_enabled' => $request->boolean('zalo_enabled'),
            'zalo_allow_attendance' => $request->boolean('zalo_allow_attendance'),
            'zalo_allow_salary' => $request->boolean('zalo_allow_salary'),
            'fingerprint_enabled' => $request->boolean('fingerprint_enabled'),
            'auto_enabled' => $request->boolean('auto_enabled'),
        ]);
        $setting->save();

        return response()->json(['ok' => true, 'message' => 'Đã lưu hình thức chấm công']);
    }

    public function storeSalaries(Request $request)
    {
        $data = $request->validate([
            'salaries' => 'required|array|min:1',
            'salaries.*.employee_id' => 'required|exists:employees,id',
            'salaries.*.salary_type' => 'required|string',
            'salaries.*.main_salary' => 'nullable|numeric|min:0',
            'salaries.*.overtime' => 'nullable|numeric|min:0',
            'salaries.*.bonus' => 'nullable|numeric|min:0',
            'salaries.*.commission' => 'nullable|numeric|min:0',
            'salaries.*.allowance' => 'nullable|numeric|min:0',
            'salaries.*.deduction' => 'nullable|numeric|min:0',
            'salaries.*.standard_workdays_per_month' => 'nullable|integer|min:1|max:31',
        ]);

        $count = 0;
        foreach ($data['salaries'] as $s) {
            EmployeeSalary::updateOrCreate(
                ['employee_id' => $s['employee_id']],
                [
                    'salary_type' => $s['salary_type'],
                    'main_salary' => $s['main_salary'] ?? 0,
                    'overtime' => $s['overtime'] ?? 0,
                    'bonus' => $s['bonus'] ?? 0,
                    'commission' => $s['commission'] ?? 0,
                    'allowance' => $s['allowance'] ?? 0,
                    'deduction' => $s['deduction'] ?? 0,
                    'standard_workdays_per_month' => $s['standard_workdays_per_month'] ?? null,
                ]
            );
            $count++;
        }

        return response()->json(['ok' => true, 'message' => 'Đã lưu lương cho ' . $count . ' nhân viên']);
    }

    private function calcShiftHours($start, $end)
    {
        [$sh, $sm] = array_map('intval', array_pad(explode(':', $start), 2, 0));
        [$eh, $em] = array_map('intval', array_pad(explode(':', $end), 2, 0));
        $diff = ($eh * 60 + $em) - ($sh * 60 + $sm);
        if ($diff <= 0) {
            $diff += 24 * 60;
        }
        return round($diff / 60, 2);
    }
}
