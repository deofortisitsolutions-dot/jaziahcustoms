<?php
namespace App\Services;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
class PayrollCalculator {
 public function calculate(Employee $employee, string $start, string $end, array $contributions=[]): array {
  $rows=Attendance::where('employee_id',$employee->id)->whereBetween('work_date',[$start,$end])->get();
  $days=max(1,Carbon::parse($start)->diffInDays(Carbon::parse($end))+1);
  $worked=$rows->where('status','present')->count(); $daily=(float)$employee->daily_rate; $hourly=(float)$employee->hourly_rate ?: $daily/8;
  $late=$rows->sum('late_minutes')/60*$hourly; $under=$rows->sum('undertime_minutes')/60*$hourly;
  $absences=$rows->where('status','absent')->count(); $absence=$absences*$daily;
  $basic=$worked*$daily; $gross=$basic; $sss=(float)($contributions['sss']??0); $philhealth=(float)($contributions['philhealth']??0); $pagibig=(float)($contributions['pagibig']??0); $other=(float)($contributions['other_deductions']??0);
  $total=$late+$under+$absence+$sss+$philhealth+$pagibig+$other;
  return ['days_worked'=>$worked,'basic_pay'=>round($basic,2),'late_deduction'=>round($late,2),'undertime_deduction'=>round($under,2),'absence_deduction'=>round($absence,2),'sss'=>$sss,'philhealth'=>$philhealth,'pagibig'=>$pagibig,'other_deductions'=>$other,'gross_pay'=>round($gross,2),'total_deductions'=>round($total,2),'net_pay'=>round($gross-$total,2)];
 }
}
