<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class Sale extends Model { use BelongsToBusiness; protected $fillable=['reference_no','sale_date','description','amount','status','void_reason','voided_by','business_id']; protected $casts=['sale_date'=>'date','amount'=>'decimal:2']; }
