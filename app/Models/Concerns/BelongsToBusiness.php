<?php
namespace App\Models\Concerns;
use App\Models\Business;
use Illuminate\Database\Eloquent\Builder;
trait BelongsToBusiness { protected static function bootBelongsToBusiness(): void { static::addGlobalScope('business',function(Builder $b){$id=session('business_id');if($id)$b->where($b->getModel()->getTable().'.business_id',$id);});static::creating(function($model){if(!$model->business_id && session('business_id'))$model->business_id=session('business_id');});} public function business(){return $this->belongsTo(Business::class);} }
