<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class Attendance extends Model { use BelongsToBusiness; protected $fillable=['employee_id','work_date','time_in','time_out','status','late_minutes','undertime_minutes','notes','business_id']; protected $casts=['work_date'=>'date']; public function employee(){return $this->belongsTo(Employee::class);} }
