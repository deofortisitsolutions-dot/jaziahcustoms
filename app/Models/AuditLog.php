<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToBusiness;
class AuditLog extends Model { use BelongsToBusiness; protected $fillable=['user_id','action','model_type','model_id','reason','metadata','business_id']; protected $casts=['metadata'=>'array']; }
