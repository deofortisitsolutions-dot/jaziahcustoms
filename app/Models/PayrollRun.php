<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class PayrollRun extends Model { use BelongsToBusiness; protected $fillable=['employee_id','period_start','period_end','days_worked','basic_pay','late_deduction','undertime_deduction','absence_deduction','sss','philhealth','pagibig','other_deductions','gross_pay','total_deductions','net_pay','status','business_id']; protected $casts=['period_start'=>'date','period_end'=>'date']; public function employee(){return $this->belongsTo(Employee::class);} }
