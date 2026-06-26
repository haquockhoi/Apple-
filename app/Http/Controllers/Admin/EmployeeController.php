<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
{
    $query = Employee::with('user');

    // Tìm kiếm
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Trạng thái
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Chức vụ
    if ($request->filled('position')) {
        $query->where('position', $request->position);
    }

    // Phòng ban
    if ($request->filled('department')) {
        $query->where('department', $request->department);
    }

    // Giới tính
    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    // Lương
    if ($request->filled('salary_from')) {
        $query->where('salary', '>=', $request->salary_from);
    }

    if ($request->filled('salary_to')) {
        $query->where('salary', '<=', $request->salary_to);
    }

    $employees = $query->latest()->paginate(15)->withQueryString();

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'total' => $employees->total(),
            'employees' => $employees->map(fn($e) => $this->formatEmployee($e))->values(),
            'pagination' => [
                'current_page' => $employees->currentPage(),
                'last_page' => $employees->lastPage(),
            ],
        ]);
    }

    $users = User::orderBy('name')->get();

    return view('admin.employees.index', compact('employees', 'users'));
}

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('admin.employees.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEmployee($request);

        if (empty($validated['code'])) {
            $validated['code'] = 'NV-' . now()->format('YmdHis');
        }

        $validated['salary'] = $validated['salary'] ?? 0;
        $validated['status'] = $request->has('status');

        if ($request->hasFile('avatar') && Schema::hasColumn('employees', 'avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('employees', 'public');
        }

        $validated  = $this->onlyExistingColumns($validated);
        $employee   = Employee::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Tạo nhân viên thành công.',
                'employee' => $this->formatEmployee($employee->fresh()->load('user')),
            ]);
        }

        return redirect()->route('admin.employees.index')->with('success', 'Tạo nhân viên thành công.');
    }

    public function show(Employee $employee)
    {
        $employee->load('user');
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $users = User::orderBy('name')->get();
        return view('admin.employees.edit', compact('employee', 'users'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $this->validateEmployee($request, $employee);

        if (empty($validated['code'])) {
            $validated['code'] = $employee->code ?: 'NV-' . now()->format('YmdHis');
        }

        $validated['salary'] = $validated['salary'] ?? 0;
        $validated['status'] = $request->has('status');

        if ($request->hasFile('avatar') && Schema::hasColumn('employees', 'avatar')) {
            if (!empty($employee->avatar)) {
                Storage::disk('public')->delete($employee->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('employees', 'public');
        }

        $validated = $this->onlyExistingColumns($validated);
        $employee->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Cập nhật nhân viên thành công.',
                'employee' => $this->formatEmployee($employee->fresh()->load('user')),
            ]);
        }

        return redirect()->route('admin.employees.index')->with('success', 'Cập nhật nhân viên thành công.');
    }

   public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Chưa chọn nhân viên nào.'], 422);
        }

        $employees = Employee::whereIn('id', $ids)->get();
        foreach ($employees as $employee) {
            if (Schema::hasColumn('employees', 'avatar') && !empty($employee->avatar)) {
                Storage::disk('public')->delete($employee->avatar);
            }
            $employee->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa ' . $employees->count() . ' nhân viên.',
        ]);
    }

    public function destroy(Request $request, Employee $employee)
    {
        if (Schema::hasColumn('employees', 'avatar') && !empty($employee->avatar)) {
            Storage::disk('public')->delete($employee->avatar);
        }

        $employee->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Xóa nhân viên thành công.']);
        }

        return redirect()->route('admin.employees.index')->with('success', 'Xóa nhân viên thành công.');
    }

    // ===== Import CSV =====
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

            if (empty($data['name'])) {
                $skipped++;
                continue;
            }

            Employee::create($this->onlyExistingColumns([
                'name'       => $data['name'],
                'code'       => !empty($data['code']) ? $data['code'] : 'NV-' . strtoupper(Str::random(6)),
                'phone'      => $data['phone'] ?? null,
                'email'      => $data['email'] ?? null,
                'position'   => $data['position'] ?? null,
                'department' => $data['department'] ?? null,
                'gender'     => $data['gender'] ?? null,
                'address'    => $data['address'] ?? null,
                'salary'     => $data['salary'] ?? 0,
                'status'     => 1,
            ]));

            $imported++;
        }

        fclose($handle);

        $message = "Import thành công {$imported} nhân viên.";
        if ($skipped > 0) {
            $message .= " ({$skipped} dòng bị bỏ qua)";
        }

        return redirect()->route('admin.employees.index')->with('success', $message);
    }

    // ===== Export CSV =====
    public function export()
    {
        $employees = Employee::latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="nhan-vien-' . now()->format('YmdHis') . '.csv"',
        ];

        $callback = function () use ($employees) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

            fputcsv($handle, [
                'Mã NV', 'Tên', 'Họ tên đầy đủ', 'Điện thoại',
                'Email', 'Giới tính', 'Chức vụ', 'Phòng ban',
                'Lương', 'Trạng thái', 'Ngày bắt đầu', 'Ngày tạo',
            ]);

            foreach ($employees as $e) {
                fputcsv($handle, [
                    $e->code,
                    $e->name,
                    $e->fullname,
                    $e->phone,
                    $e->email,
                    $e->gender,
                    $e->position,
                    $e->department,
                    $e->salary,
                    $e->status ? 'Đang làm' : 'Đã nghỉ',
                    $e->start_date ? \Illuminate\Support\Carbon::parse($e->start_date)->format('d/m/Y') : '',
                    $e->created_at?->format('d/m/Y'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function quickStoreGroup(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:employee_groups,name'],
    ], [
        'name.required' => 'Vui lòng nhập tên nhóm nhân viên.',
        'name.unique'   => 'Nhóm nhân viên này đã tồn tại.',
    ]);

    $group = \App\Models\EmployeeGroup::create([
        'name' => $request->name,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Tạo nhóm nhân viên thành công.',
        'group'   => [
            'id'   => $group->id,
            'name' => $group->name,
        ],
    ]);
}

    // ===== Helpers =====
    private function validateEmployee(Request $request, ?Employee $employee = null): array
    {
        $id = $employee?->id;

        return $request->validate([
            'user_id'         => ['nullable', 'exists:users,id'],
            'code'            => ['nullable', 'string', 'max:255', 'unique:employees,code,' . $id],
            'name'            => ['required', 'string', 'max:255'],
            'fullname'        => ['nullable', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:50'],
            'email'           => ['nullable', 'email', 'max:255'],
            'gender'          => ['nullable', 'string', 'max:20'],
            'birthday'        => ['nullable', 'date'],
            'address'         => ['nullable', 'string'],
            'position'        => ['nullable', 'string', 'max:255'],
            'department'      => ['nullable', 'string', 'max:255'],
            'salary'          => ['nullable', 'numeric', 'min:0'],
            'status'          => ['nullable'],
            'avatar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'start_date'      => ['nullable', 'date'],
            'note'            => ['nullable', 'string'],
            'identity_number' => ['nullable', 'string', 'max:50'],
            'province'        => ['nullable', 'string', 'max:255'],
            'ward'            => ['nullable', 'string', 'max:255'],
            'facebook'        => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function onlyExistingColumns(array $data): array
    {
        $columns = Schema::getColumnListing('employees');
        return collect($data)->only($columns)->toArray();
    }

    private function formatEmployee(Employee $employee): array
    {
        return [
            'id'         => $employee->id,
            'code'       => $employee->code,
            'name'       => $employee->name,
            'fullname'   => $employee->fullname,
            'phone'      => $employee->phone,
            'email'      => $employee->email,
            'gender'     => $employee->gender,
            'birthday'   => $employee->birthday
                ? \Illuminate\Support\Carbon::parse($employee->birthday)->format('Y-m-d')
                : null,
            'address'    => $employee->address,
            'position'   => $employee->position,
            'department' => $employee->department,
            'salary'     => $employee->salary,
            'status'     => (bool) $employee->status,
            'user_id'    => $employee->user_id,
            'avatar'     => $employee->avatar ?? null,
            'avatar_url' => !empty($employee->avatar)
                ? asset('storage/' . $employee->avatar)
                : null,
            'note'            => $employee->note,
            'start_date'      => $employee->start_date,
            'identity_number' => $employee->identity_number,
            'province'        => $employee->province,
            'ward'            => $employee->ward,
            'facebook'        => $employee->facebook,
            'update_url'      => route('admin.employees.update', $employee),
            'delete_url'      => route('admin.employees.destroy', $employee),
        ];
    }
}