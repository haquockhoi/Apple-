<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmployeeSalary extends Model
{
    protected $fillable = [
        'employee_id', 'salary_type', 'main_salary', 'overtime',
        'bonus', 'commission', 'allowance', 'deduction',
        'standard_workdays_per_month',
    ];
    protected $casts = [
        'main_salary' => 'decimal:2',
        'overtime' => 'decimal:2',
        'bonus' => 'decimal:2',
        'commission' => 'decimal:2',
        'allowance' => 'decimal:2',
        'deduction' => 'decimal:2',
        'standard_workdays_per_month' => 'integer',
    ];
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
