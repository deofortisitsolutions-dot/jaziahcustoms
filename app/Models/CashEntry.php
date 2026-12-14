<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class CashEntry extends Model { use BelongsToBusiness; protected $fillable=['entry_date','type','reference_no','description','amount','business_id']; protected $casts=['entry_date'=>'date','amount'=>'decimal:2']; }
