<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class InventoryMovement extends Model { use BelongsToBusiness; protected $fillable=['supply_id','type','quantity','unit_cost','reference','notes','created_by','business_id']; protected $casts=['quantity'=>'decimal:3','unit_cost'=>'decimal:2']; public function supply(){return $this->belongsTo(Supply::class);} public function creator(){return $this->belongsTo(User::class,'created_by');} }
