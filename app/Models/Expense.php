<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class Expense extends Model { use BelongsToBusiness; protected $fillable=['voucher_no','expense_date','payee','category','description','amount','status','approved_by','business_id']; protected $casts=['expense_date'=>'date','amount'=>'decimal:2']; }
