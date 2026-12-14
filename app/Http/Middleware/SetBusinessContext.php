<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\Business;
class SetBusinessContext { public function handle(Request $r, Closure $next){$user=$r->user();if($user){$allowed=$user->businesses()->where('active',true)->pluck('businesses.id');$id=session('business_id');if(!$id || !$allowed->contains((int)$id))session(['business_id'=>$allowed->first()]);}return $next($r);} }
