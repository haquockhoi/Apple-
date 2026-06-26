<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalarySheetItem extends Model
{
    protected $fillable = [
        'salary_sheet_id', 'employee_id', 'main_salary', 'overtime', 'commission',
        'allowance', 'bonus', 'deduction', 'total_income', 'net_salary', 'note',
    ];

    protected $casts = [
        'main_salary' => 'decimal:2',
        'overtime' => 'decimal:2',
        'commission' => 'decimal:2',
        'allowance' => 'decimal:2',
        'bonus' => 'decimal:2',
        'deduction' => 'decimal:2',
        'total_income' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function sheet()
    {
        return $this->belongsTo(SalarySheet::class, 'salary_sheet_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
