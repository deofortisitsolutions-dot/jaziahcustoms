<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class Employee extends Model { use BelongsToBusiness; protected $fillable=['employee_no','name','position','daily_rate','hourly_rate','rest_day','active','business_id']; protected $casts=['active'=>'boolean','daily_rate'=>'decimal:2','hourly_rate'=>'decimal:2']; public function attendance(){return $this->hasMany(Attendance::class);} }
