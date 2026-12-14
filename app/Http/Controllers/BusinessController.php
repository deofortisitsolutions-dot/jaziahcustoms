<?php
namespace App\Http\Controllers;
use App\Models\Business;
use Illuminate\Http\Request;
class BusinessController extends Controller { private function admin(): void { abort_unless(auth()->user()->role === 'admin',403); } public function switch(Request $r){$d=$r->validate(['business_id'=>'required|integer']);abort_unless($r->user()->businesses()->where('businesses.id',$d['business_id'])->exists(),403);session(['business_id'=>(int)$d['business_id']]);return back();} public function index(){return view('businesses.index',['businesses'=>auth()->user()->businesses()->where('active',true)->get()]);} public function store(Request $r){$this->admin();$d=$r->validate(['name'=>'required|string|max:255','code'=>'required|string|max:30|unique:businesses,code']);$business=Business::create($d);auth()->user()->businesses()->attach($business->id,['role'=>'admin']);session(['business_id'=>$business->id]);return redirect()->route('businesses')->with('success','Business added successfully.');} }
