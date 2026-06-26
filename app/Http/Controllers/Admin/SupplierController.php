<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupplierController extends Controller
{public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('supplier_code', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

       if (in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status === 'active');
        }

        if ($request->filled('supplier_group')) {
            $query->where('supplier_group', $request->supplier_group);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

       $suppliers = $query->latest()->paginate(10)->withQueryString();

        $supplierGroups = Supplier::whereNotNull('supplier_group')
            ->where('supplier_group', '!=', '')
            ->distinct()
            ->orderBy('supplier_group')
            ->pluck('supplier_group');

        return view('admin.suppliers.index', compact('suppliers', 'supplierGroups'));
    }

    public function create()
    {
        return redirect()->route('admin.suppliers.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:255', 'unique:suppliers,code'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'province' => ['nullable', 'string', 'max:255'],
            'ward' => ['nullable', 'string', 'max:255'],
            'supplier_group' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
            'status' => ['nullable'],
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = 'NCC-' . strtoupper(Str::random(6));
        }

        $validated['supplier_code'] = $validated['code'];
        $validated['status'] = $request->has('status');

        $supplier = Supplier::create($validated)->fresh();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tạo nhà cung cấp thành công.',
                'supplier' => $this->formatSupplier($supplier),
            ]);
        }

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Tạo nhà cung cấp thành công.');
    }

    public function show(Supplier $supplier)
    {
        return view('admin.suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return redirect()->route('admin.suppliers.index');
    }

    public function toggleStatus(Request $request, Supplier $supplier)
    {
        $supplier->status = ! $supplier->status;
        $supplier->save();

        $message = $supplier->status
            ? 'Đã kích hoạt lại nhà cung cấp.'
            : 'Đã ngừng hoạt động nhà cung cấp.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status'  => (bool) $supplier->status,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:255', 'unique:suppliers,code,' . $supplier->id],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'province' => ['nullable', 'string', 'max:255'],
            'ward' => ['nullable', 'string', 'max:255'],
            'supplier_group' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
            'status' => ['nullable'],
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = $supplier->code ?: 'NCC-' . strtoupper(Str::random(6));
        }

        $validated['supplier_code'] = $validated['code'];
        unset($validated['status']);

        $supplier->update($validated);
        $supplier->refresh();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật nhà cung cấp thành công.',
                'supplier' => $this->formatSupplier($supplier),
            ]);
        }

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Cập nhật nhà cung cấp thành công.');
    }

    public function destroy(Request $request, Supplier $supplier)
    {
        $supplier->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Xóa nhà cung cấp thành công.',
            ]);
        }

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'Xóa nhà cung cấp thành công.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'Chưa chọn nhà cung cấp nào.'], 422);
        }

        $count = Supplier::whereIn('id', $ids)->count();
        Supplier::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "Đã xóa {$count} nhà cung cấp.",
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'import_file.required' => 'Vui lòng chọn file CSV.',
            'import_file.mimes'    => 'Chỉ chấp nhận file .csv hoặc .txt.',
        ]);

        $handle   = fopen($request->file('import_file')->getRealPath(), 'r');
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

            $code = !empty($data['code']) ? $data['code'] : 'NCC-' . strtoupper(Str::random(6));

            if (Supplier::where('supplier_code', $code)->exists()) {
                $skipped++;
                continue;
            }

            Supplier::create([
                'name'           => $data['name'],
                'phone'          => $data['phone'] ?? null,
                'email'          => $data['email'] ?? null,
                'code'           => $code,
                'supplier_code'  => $code,
                'address'        => $data['address'] ?? null,
                'province'       => $data['province'] ?? null,
                'supplier_group' => $data['supplier_group'] ?? null,
                'note'           => $data['note'] ?? null,
                'status'         => 1,
            ]);

            $imported++;
        }

        fclose($handle);

        $message = "Import thành công {$imported} nhà cung cấp.";
        if ($skipped > 0) {
            $message .= " ({$skipped} dòng bị bỏ qua do trùng mã hoặc thiếu tên)";
        }

        return redirect()->route('admin.suppliers.index')->with('success', $message);
    }

    public function export()
    {
        $suppliers = Supplier::latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="nha-cung-cap-' . now()->format('YmdHis') . '.csv"',
        ];

        $callback = function () use ($suppliers) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

            fputcsv($handle, ['Mã NCC', 'Tên', 'Điện thoại', 'Email', 'Khu vực', 'Nhóm NCC', 'Địa chỉ', 'Trạng thái', 'Ngày tạo']);

            foreach ($suppliers as $s) {
                fputcsv($handle, [
                    $s->code ?? $s->supplier_code,
                    $s->name,
                    $s->phone,
                    $s->email,
                    $s->province,
                    $s->supplier_group,
                    $s->address,
                    $s->status ? 'Đang hoạt động' : 'Ngừng hoạt động',
                    $s->created_at?->format('d/m/Y'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function formatSupplier(Supplier $supplier): array
    {
        return [
            'id' => $supplier->id,
            'code' => $supplier->code ?? 'NCC' . str_pad($supplier->id, 6, '0', STR_PAD_LEFT),
            'supplier_code' => $supplier->supplier_code,
            'name' => $supplier->name,
            'phone' => $supplier->phone,
            'email' => $supplier->email,
            'address' => $supplier->address,
            'province' => $supplier->province,
            'ward' => $supplier->ward,
            'supplier_group' => $supplier->supplier_group,
            'note' => $supplier->note,
            'status' => (bool) $supplier->status,
            'update_url' => route('admin.suppliers.update', $supplier),
            'delete_url' => route('admin.suppliers.destroy', $supplier),
        ];
    }
}
