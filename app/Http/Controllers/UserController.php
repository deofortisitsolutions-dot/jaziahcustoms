<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller { private function admin(): void { abort_unless(auth()->user()->role === 'admin', 403); } public function index(){ $this->admin(); return view('users.index',['users'=>User::latest()->paginate(20)]); } public function store(Request $r){$this->admin();$d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:8','role'=>'required|in:admin,staff']);User::create($d);return back()->with('success','User created successfully.');} }
