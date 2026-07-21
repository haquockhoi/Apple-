<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PayrollSheetController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\PurchaseReturnController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeSetupController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CashFlowController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    if ($role === 'customer') {
        return redirect()->route('customer.dashboard');
    }

    return redirect()->route('login');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
  Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/admin/dashboard/data', [DashboardController::class, 'data'])
    ->name('admin.dashboard.data');

    Route::post('/admin/employee-groups/quick-store', [EmployeeController::class, 'quickStoreGroup'])
    ->name('admin.employee-groups.quick-store');



    Route::get('/admin/reports/customers',
        [\App\Http\Controllers\Admin\CustomerReportController::class, 'index']
    )->name('admin.reports.customers');

    Route::get('/admin/reports/customers/data',
        [\App\Http\Controllers\Admin\CustomerReportController::class, 'data']
    )->name('admin.reports.customers.data');

    Route::get('/admin/reports/customers/export',
        [\App\Http\Controllers\Admin\CustomerReportController::class, 'export']
    )->name('admin.reports.customers.export');

    Route::get('/admin/reports/products',
        [\App\Http\Controllers\Admin\ProductReportController::class, 'index']
    )->name('admin.reports.products');

    Route::get('/admin/reports/products/data',
        [\App\Http\Controllers\Admin\ProductReportController::class, 'data']
    )->name('admin.reports.products.data');

    Route::get('/admin/reports/products/export',
        [\App\Http\Controllers\Admin\ProductReportController::class, 'export']
    )->name('admin.reports.products.export');

    Route::get('/admin/reports/orders',
        [\App\Http\Controllers\Admin\OrderReportController::class, 'index']
    )->name('admin.reports.orders');

    Route::get('/admin/reports/orders/data',
        [\App\Http\Controllers\Admin\OrderReportController::class, 'data']
    )->name('admin.reports.orders.data');

    Route::get('/admin/reports/orders/export',
        [\App\Http\Controllers\Admin\OrderReportController::class, 'export']
    )->name('admin.reports.orders.export');




    Route::get('/admin/reports/sales-channels',
        [\App\Http\Controllers\Admin\SalesChannelReportController::class, 'index']
    )->name('admin.reports.sales-channels');

    Route::get('/admin/reports/sales-channels/data',
        [\App\Http\Controllers\Admin\SalesChannelReportController::class, 'data']
    )->name('admin.reports.sales-channels.data');

    Route::get('/admin/reports/sales-channels/export',
        [\App\Http\Controllers\Admin\SalesChannelReportController::class, 'export']
    )->name('admin.reports.sales-channels.export');

    Route::get('/admin/reports/employees', [\App\Http\Controllers\Admin\EmployeeReportController::class, 'index'])->name('admin.reports.employees');
    Route::get('/admin/reports/employees/data', [\App\Http\Controllers\Admin\EmployeeReportController::class, 'data'])->name('admin.reports.employees.data');
    Route::get('/admin/reports/employees/export', [\App\Http\Controllers\Admin\EmployeeReportController::class, 'export'])->name('admin.reports.employees.export');

    Route::get('/admin/reports/suppliers',
        [\App\Http\Controllers\Admin\SupplierReportController::class, 'index']
    )->name('admin.reports.suppliers');

    Route::get('/admin/reports/suppliers/data',
        [\App\Http\Controllers\Admin\SupplierReportController::class, 'data']
    )->name('admin.reports.suppliers.data');

    Route::get('/admin/reports/suppliers/export',
        [\App\Http\Controllers\Admin\SupplierReportController::class, 'export']
    )->name('admin.reports.suppliers.export');

Route::get('/admin/reports/end-of-day', [\App\Http\Controllers\Admin\ReportController::class, 'endOfDay'])
    ->name('admin.reports.end-of-day');

    Route::post('/admin/categories/quick-store', [CategoryController::class, 'quickStore'])
        ->name('admin.categories.quick-store');
    Route::resource('/admin/categories', CategoryController::class)->names('admin.categories');

    Route::get('/admin/products/export/excel', [ProductController::class, 'export'])
        ->name('admin.products.export');
    Route::post('/admin/products/import/csv', [ProductController::class, 'import'])
        ->name('admin.products.import');
   Route::post('/admin/products/bulk-destroy', [ProductController::class, 'bulkDestroy'])->name('admin.products.bulk-destroy');
    Route::resource('/admin/products', ProductController::class)->names('admin.products');
  Route::get('/admin/purchase-orders/export', [PurchaseOrderController::class, 'export'])->name('admin.purchase-orders.export');
    Route::get('/admin/purchase-orders/{purchase_order}/export-detail', [PurchaseOrderController::class, 'exportDetail'])->name('admin.purchase-orders.export-detail');
  Route::post('/admin/purchase-orders/{purchase_order}/quick-update', [PurchaseOrderController::class, 'quickUpdate'])->name('admin.purchase-orders.quick-update');
   Route::post('/admin/purchase-orders/bulk-destroy', [PurchaseOrderController::class, 'bulkDestroy'])->name('admin.purchase-orders.bulk-destroy');
    Route::resource('/admin/purchase-orders', PurchaseOrderController::class)->names('admin.purchase-orders');
    Route::resource('/admin/purchase-returns', PurchaseReturnController::class)->names('admin.purchase-returns');
// Customers — import/export/toggle PHẢI đặt TRƯỚC resource
    Route::post('/admin/customers/import', [CustomerController::class, 'import'])
        ->name('admin.customers.import');
    Route::get('/admin/customers/export', [CustomerController::class, 'export'])
        ->name('admin.customers.export');
    Route::patch('/admin/customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])
        ->name('admin.customers.toggle-status');
   Route::get('/admin/customers/{customer}/addresses', [CustomerController::class, 'addresses'])->name('admin.customers.addresses');
    Route::post('/admin/customers/{customer}/addresses', [CustomerController::class, 'storeAddress'])->name('admin.customers.addresses.store');
    Route::get('/admin/customers/{customer}/debts', [CustomerController::class, 'debts'])->name('admin.customers.debts');
    Route::post('/admin/customers/bulk-destroy', [CustomerController::class, 'bulkDestroy'])->name('admin.customers.bulk-destroy');
    Route::resource('/admin/customers', CustomerController::class)->names('admin.customers');

  Route::post('/admin/suppliers/import', [SupplierController::class, 'import'])
        ->name('admin.suppliers.import');
    Route::get('/admin/suppliers/export', [SupplierController::class, 'export'])
        ->name('admin.suppliers.export');
    Route::patch('/admin/suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])
        ->name('admin.suppliers.toggle-status');
   Route::post('/admin/suppliers/bulk-destroy', [SupplierController::class, 'bulkDestroy'])->name('admin.suppliers.bulk-destroy');
    Route::resource('/admin/suppliers', SupplierController::class)->names('admin.suppliers');
    Route::post('/admin/employees/import', [EmployeeController::class, 'import'])
    ->name('admin.employees.import');

Route::get('/admin/employees/export', [EmployeeController::class, 'export'])
    ->name('admin.employees.export');

Route::post('/admin/employees/bulk-destroy', [EmployeeController::class, 'bulkDestroy'])->name('admin.employees.bulk-destroy');
    Route::resource('/admin/employees', EmployeeController::class)
    ->names('admin.employees');

    // ===== Thiết lập nhân viên (Khởi tạo) =====
    Route::get('/admin/employee-setup', [EmployeeSetupController::class, 'index'])
       ->name('admin.employee-setup.index');

    Route::post('/admin/employee-setup/employees', [EmployeeSetupController::class, 'storeEmployees'])
      ->name('admin.employee-setup.employees.store');

    Route::post('/admin/employee-setup/accounts', [EmployeeSetupController::class, 'storeAccount'])
       ->name('admin.employee-setup.accounts.store');

    Route::post('/admin/employee-setup/shifts', [EmployeeSetupController::class, 'storeShifts'])
        ->name('admin.employee-setup.shifts.store');

    Route::get('/admin/employee-setup/schedule', [EmployeeSetupController::class, 'scheduleData'])
        ->name('admin.employee-setup.schedule.data');
    Route::post('/admin/employee-setup/schedule', [EmployeeSetupController::class, 'storeSchedule'])
        ->name('admin.employee-setup.schedule.store');
    Route::delete('/admin/employee-setup/schedule/{schedule}', [EmployeeSetupController::class, 'destroySchedule'])
      ->name('admin.employee-setup.schedule.destroy');
    
    Route::get('/admin/employee-setup/lich-lam-viec', [EmployeeSetupController::class, 'scheduleConfig'])
    ->name('admin.employee-setup.schedule.page');
    Route::get('/admin/employee-setup/bang-cham-cong', [EmployeeSetupController::class, 'timesheetPage'])
    ->name('admin.employee-setup.timesheet');

   Route::post('/admin/employee-setup/attendance', [EmployeeSetupController::class, 'storeAttendance'])
        ->name('admin.employee-setup.attendance.store');

Route::post('/admin/employee-setup/salaries', [EmployeeSetupController::class, 'storeSalaries'])
        ->name('admin.employee-setup.salaries.store');
Route::post('/admin/employee-setup/payroll', [EmployeeSetupController::class, 'storePayroll'])
        ->name('admin.employee-setup.payroll.store');

    Route::get('/admin/employee-setup/cham-cong', [EmployeeSetupController::class, 'attendanceConfig'])
        ->name('admin.employee-setup.attendance-config');
    Route::post('/admin/employee-setup/cham-cong', [EmployeeSetupController::class, 'storeTimekeeping'])
        ->name('admin.employee-setup.timekeeping.store');

    Route::get('/admin/employee-setup/ca-lam-viec', [EmployeeSetupController::class, 'shiftList'])
        ->name('admin.employee-setup.shift-list');
    Route::post('/admin/employee-setup/ca-lam-viec', [EmployeeSetupController::class, 'storeShiftItem'])
        ->name('admin.employee-setup.shift-list.store');
    Route::put('/admin/employee-setup/ca-lam-viec/{shift}', [EmployeeSetupController::class, 'updateShiftItem'])
        ->name('admin.employee-setup.shift-list.update');
    Route::post('/admin/employee-setup/ca-lam-viec/{shift}/toggle', [EmployeeSetupController::class, 'toggleShiftItem'])
        ->name('admin.employee-setup.shift-list.toggle');
    Route::delete('/admin/employee-setup/ca-lam-viec/{shift}', [EmployeeSetupController::class, 'destroyShiftItem'])
        ->name('admin.employee-setup.shift-list.destroy');

    Route::get('/admin/employee-setup/tinh-luong', [EmployeeSetupController::class, 'salaryConfig'])
        ->name('admin.employee-setup.salary-config');
   Route::post('/admin/employee-setup/tinh-luong', [EmployeeSetupController::class, 'storePayrollSetting'])
        ->name('admin.employee-setup.payroll-setting.store');

    Route::get('/admin/employee-setup/phu-cap', [EmployeeSetupController::class, 'allowanceList'])
        ->name('admin.employee-setup.allowance-list');
    Route::post('/admin/employee-setup/phu-cap', [EmployeeSetupController::class, 'storeAllowance'])
        ->name('admin.employee-setup.allowance-list.store');
    Route::put('/admin/employee-setup/phu-cap/{allowance}', [EmployeeSetupController::class, 'updateAllowance'])
        ->name('admin.employee-setup.allowance-list.update');
    Route::delete('/admin/employee-setup/phu-cap/{allowance}', [EmployeeSetupController::class, 'destroyAllowance'])
        ->name('admin.employee-setup.allowance-list.destroy');

    Route::get('/admin/employee-setup/giam-tru', [EmployeeSetupController::class, 'deductionList'])
        ->name('admin.employee-setup.deduction-list');
    Route::post('/admin/employee-setup/giam-tru', [EmployeeSetupController::class, 'storeDeduction'])
        ->name('admin.employee-setup.deduction-list.store');
    Route::put('/admin/employee-setup/giam-tru/{deduction}', [EmployeeSetupController::class, 'updateDeduction'])
        ->name('admin.employee-setup.deduction-list.update');
    Route::delete('/admin/employee-setup/giam-tru/{deduction}', [EmployeeSetupController::class, 'destroyDeduction'])
        ->name('admin.employee-setup.deduction-list.destroy');

    Route::get('/admin/employee-setup/mau-luong', [EmployeeSetupController::class, 'templateList'])
        ->name('admin.employee-setup.template-list');
    Route::post('/admin/employee-setup/mau-luong', [EmployeeSetupController::class, 'storeTemplate'])
        ->name('admin.employee-setup.template-list.store');
    Route::put('/admin/employee-setup/mau-luong/{template}', [EmployeeSetupController::class, 'updateTemplate'])
        ->name('admin.employee-setup.template-list.update');
   Route::delete('/admin/employee-setup/mau-luong/{template}', [EmployeeSetupController::class, 'destroyTemplate'])
        ->name('admin.employee-setup.template-list.destroy');

    Route::get('/admin/employee-setup/ngay-lam', [EmployeeSetupController::class, 'workdaysConfig'])
        ->name('admin.employee-setup.workdays-config');
    Route::put('/admin/employee-setup/ngay-lam/chi-nhanh/{branch}', [EmployeeSetupController::class, 'updateBranchDays'])
        ->name('admin.employee-setup.branch-days.update');
    Route::post('/admin/employee-setup/ngay-le', [EmployeeSetupController::class, 'storeHoliday'])
        ->name('admin.employee-setup.holiday.store');
    Route::put('/admin/employee-setup/ngay-le/{holiday}', [EmployeeSetupController::class, 'updateHoliday'])
        ->name('admin.employee-setup.holiday.update');
   Route::delete('/admin/employee-setup/ngay-le/{holiday}', [EmployeeSetupController::class, 'destroyHoliday'])
        ->name('admin.employee-setup.holiday.destroy');

    Route::get('/admin/employee-setup/zalo', [EmployeeSetupController::class, 'zaloConfig'])
        ->name('admin.employee-setup.zalo-config');
    Route::post('/admin/employee-setup/zalo', [EmployeeSetupController::class, 'storeZalo'])
        ->name('admin.employee-setup.zalo.store');
    Route::get('/admin/employee-setup/may-cham-cong', [EmployeeSetupController::class, 'deviceConfig'])
        ->name('admin.employee-setup.device-config');
    Route::get('/admin/sales', [SaleController::class, 'index'])
        ->name('admin.sales.index');
  Route::post('/admin/sales/checkout', [SaleController::class, 'checkout'])
        ->name('admin.sales.checkout');
    Route::post('/admin/sales/return', [SaleController::class, 'storeReturn'])
        ->name('admin.sales.return');
    Route::get('/admin/reports/end-of-day/data', [\App\Http\Controllers\Admin\ReportController::class, 'endOfDayData'])
    ->name('admin.reports.end-of-day.data');


    Route::post(
        '/admin/reports/end-of-day/export',
        [\App\Http\Controllers\Admin\EndOfDayReportExportController::class, 'store']
    )->name('admin.reports.end-of-day.export.create');

    Route::get(
        '/admin/reports/end-of-day/export/{token}/status',
        [\App\Http\Controllers\Admin\EndOfDayReportExportController::class, 'status']
    )->name('admin.reports.end-of-day.export.status');

    Route::get(
        '/admin/reports/end-of-day/export/{token}/download',
        [\App\Http\Controllers\Admin\EndOfDayReportExportController::class, 'download']
    )->name('admin.reports.end-of-day.export.download');


    Route::get('/admin/reports/sales',
        [\App\Http\Controllers\Admin\ReportController::class, 'salesReport']
    )->name('admin.reports.sales');

    Route::get('/admin/reports/sales/data',
        [\App\Http\Controllers\Admin\ReportController::class, 'salesReportData']
    )->name('admin.reports.sales.data');

    Route::get('/admin/reports/sales/export',
        [\App\Http\Controllers\Admin\ReportController::class, 'salesReportExport']
    )->name('admin.reports.sales.export');


    Route::get('/admin/returns', [ReturnController::class, 'index'])->name('admin.returns.index');
    Route::get('/admin/returns/create', [ReturnController::class, 'create'])->name('admin.returns.create');
    Route::post('/admin/returns', [ReturnController::class, 'store'])->name('admin.returns.store');
    Route::post('/admin/sales-channels/quick-store', [OrderController::class, 'storeSalesChannel'])
        ->name('admin.sales-channels.quick-store');
    Route::patch('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.update-status');
    Route::patch('/admin/orders/{order}/note', [OrderController::class, 'updateNote'])->name('admin.orders.update-note');
    Route::post('/admin/orders/import', [OrderController::class, 'import'])->name('admin.orders.import');
    Route::get('/admin/api/orders', [OrderController::class, 'apiIndex'])
        ->name('admin.api.orders.index');
    Route::post('/admin/orders/bulk-destroy', [OrderController::class, 'bulkDestroy'])->name('admin.orders.bulk-destroy');
    Route::resource('/admin/orders', OrderController::class)->names('admin.orders');
    // BẢNG HOA HỒNG KIOT
Route::get('/admin/commissions', [\App\Http\Controllers\Admin\CommissionController::class, 'index'])
    ->name('admin.commissions.index');
Route::post('/admin/commissions/rules', [\App\Http\Controllers\Admin\CommissionController::class, 'storeRule'])
    ->name('admin.commissions.store-rule');
Route::post('/admin/commissions/{rule}/items', [\App\Http\Controllers\Admin\CommissionController::class, 'saveItems'])
    ->name('admin.commissions.save-items');
Route::get('/admin/commissions/export', [\App\Http\Controllers\Admin\CommissionController::class, 'export'])
    ->name('admin.commissions.export');
Route::post('/admin/commissions/import', [\App\Http\Controllers\Admin\CommissionController::class, 'importPage'])
    ->name('admin.commissions.import');


    // Reviews
    Route::get('/admin/reviews', [ReviewController::class, 'index'])
        ->name('admin.reviews.index');
    Route::get('/admin/reviews/{review}', [ReviewController::class, 'show'])
        ->name('admin.reviews.show');
    Route::patch('/admin/reviews/{review}/status', [ReviewController::class, 'updateStatus'])
        ->name('admin.reviews.update-status');
    Route::delete('/admin/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('admin.reviews.destroy');

    Route::get('/admin/payroll-sheets', [PayrollSheetController::class, 'index'])->name('admin.payroll-sheets.index');

Route::post('/admin/payroll-sheets', [PayrollSheetController::class, 'store'])->name('admin.payroll-sheets.store');

Route::get('/admin/payroll-sheets/{sheet}', [PayrollSheetController::class, 'edit'])->name('admin.payroll-sheets.edit');

Route::put('/admin/payroll-sheets/{sheet}', [PayrollSheetController::class, 'update'])->name('admin.payroll-sheets.update');

Route::post('/admin/payroll-sheets/{sheet}/lock', [PayrollSheetController::class, 'lock'])->name('admin.payroll-sheets.lock');

Route::post('/admin/payroll-sheets/{sheet}/pay', [PayrollSheetController::class, 'pay'])->name('admin.payroll-sheets.pay');

Route::post('/admin/payroll-sheets/{sheet}/cancel', [PayrollSheetController::class, 'cancel'])->name('admin.payroll-sheets.cancel');

Route::get('/admin/payroll-sheets/{sheet}/export', [PayrollSheetController::class, 'export'])->name('admin.payroll-sheets.export');
Route::get('/admin/payroll-sheets/export/all', [PayrollSheetController::class, 'exportAll'])
    ->name('admin.payroll-sheets.export-all');

    // CASH FLOW MODULE ROUTES
    Route::get('/admin/cash-flow', [CashFlowController::class, 'index'])
        ->name('admin.cash-flow.index');

    Route::get('/admin/cash-flow/data', [CashFlowController::class, 'data'])
        ->name('admin.cash-flow.data');

    Route::post('/admin/cash-flow/store', [CashFlowController::class, 'store'])
        ->name('admin.cash-flow.store');

    Route::get('/admin/cash-flow/parties', [CashFlowController::class, 'parties'])
        ->name('admin.cash-flow.parties');

    Route::post('/admin/cash-flow/parties', [CashFlowController::class, 'storeParty'])
        ->name('admin.cash-flow.parties.store');

    Route::get('/admin/cash-flow/export', [CashFlowController::class, 'export'])
        ->name('admin.cash-flow.export');

    Route::post('/admin/cash-flow/{cashFlow}/cancel', [CashFlowController::class, 'cancel'])
        ->name('admin.cash-flow.cancel');

    Route::get('/admin/cash-flow/{cashFlow}/print', [CashFlowController::class, 'print'])
        ->name('admin.cash-flow.print');
Route::put('/admin/cash-flow/{cashFlow}', [CashFlowController::class, 'update'])
        ->name('admin.cash-flow.update');

});

Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/staff/dashboard', function () {
        return view('staff.dashboard');
    })->name('staff.dashboard');
});

Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// APPLE_I18N_ROUTE
Route::post('/locale/{locale}', [\App\Http\Controllers\LocaleController::class, 'switch'])
    ->where('locale', 'vi|en')
    ->name('locale.switch');

// =========================================================
// APPLE_ACCOUNT_SECURITY_ROUTES
// =========================================================

Route::middleware('auth')->group(function () {
    Route::get(
        '/account/two-factor-challenge',
        [\App\Http\Controllers\Auth\AccountTwoFactorChallengeController::class, 'show']
    )->name('account.two-factor.challenge');

    Route::post(
        '/account/two-factor-challenge',
        [\App\Http\Controllers\Auth\AccountTwoFactorChallengeController::class, 'verify']
    )->name('account.two-factor.verify');
});

Route::middleware([
    'auth',
    'admin',
    \App\Http\Middleware\EnsureTwoFactorVerified::class
])->group(function () {

    Route::get(
        '/admin/account',
        [\App\Http\Controllers\Admin\AccountController::class, 'index']
    )->name('admin.account.index');

    Route::patch(
        '/admin/account/profile',
        [\App\Http\Controllers\Admin\AccountController::class, 'updateProfile']
    )->name('admin.account.profile');

    Route::put(
        '/admin/account/password',
        [\App\Http\Controllers\Admin\AccountController::class, 'changePassword']
    )->name('admin.account.password');

    Route::post(
        '/admin/account/two-factor/prepare',
        [\App\Http\Controllers\Admin\AccountController::class, 'prepareTwoFactor']
    )->name('admin.account.two-factor.prepare');

    Route::post(
        '/admin/account/two-factor/enable',
        [\App\Http\Controllers\Admin\AccountController::class, 'enableTwoFactor']
    )->name('admin.account.two-factor.enable');

    Route::delete(
        '/admin/account/two-factor/disable',
        [\App\Http\Controllers\Admin\AccountController::class, 'disableTwoFactor']
    )->name('admin.account.two-factor.disable');

    Route::get(
        '/admin/account/addresses/provinces',
        [\App\Http\Controllers\Admin\AccountAddressController::class, 'provinces']
    )->name('admin.account.addresses.provinces');

    Route::get(
        '/admin/account/addresses/wards',
        [\App\Http\Controllers\Admin\AccountAddressController::class, 'wards']
    )->name('admin.account.addresses.wards');

    Route::post(
        '/admin/account/sessions/{session}/confirm',
        [\App\Http\Controllers\Admin\AccountController::class, 'confirmSession']
    )->name('admin.account.sessions.confirm');

    Route::delete(
        '/admin/account/sessions/{session}',
        [\App\Http\Controllers\Admin\AccountController::class, 'revokeSession']
    )->name('admin.account.sessions.revoke');

    Route::delete(
        '/admin/account/sessions',
        [\App\Http\Controllers\Admin\AccountController::class, 'revokeOtherSessions']
    )->name('admin.account.sessions.revoke-others');
});

