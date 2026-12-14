<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Business extends Model { protected $fillable=['name','code','active']; protected $casts=['active'=>'boolean']; public function users(){return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();} }
