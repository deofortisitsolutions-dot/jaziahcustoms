<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class Supply extends Model { use BelongsToBusiness; protected $fillable=['name','sku','category','unit','beginning_quantity','reorder_level','unit_cost','active','business_id']; protected $casts=['beginning_quantity'=>'decimal:3','reorder_level'=>'decimal:3','unit_cost'=>'decimal:2','active'=>'boolean']; public function movements(){return $this->hasMany(InventoryMovement::class);} public function totalIn(){return (float)$this->movements()->whereIn('type',['stock_in','adjustment_in'])->sum('quantity');} public function totalOut(){return (float)$this->movements()->whereIn('type',['stock_out','adjustment_out'])->sum('quantity');} public function currentQuantity(){return (float)$this->beginning_quantity + $this->totalIn() - $this->totalOut();} public function isLowStock(){return $this->currentQuantity() <= (float)$this->reorder_level;} }
