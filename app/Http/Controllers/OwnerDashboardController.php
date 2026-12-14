<?php
namespace App\Http\Controllers;
use App\Models\{Employee,Sale,Expense,Attendance};
use Carbon\Carbon;
class OwnerDashboardController extends Controller { public function index(){ $today=now()->toDateString(); $sales=Sale::where('status','posted')->sum('amount'); $expenses=Expense::where('status','approved')->sum('amount'); $profit=$sales-$expenses; $roi=$expenses>0?($profit/$expenses)*100:null; $labels=[];$salesSeries=[];$expenseSeries=[];for($i=6;$i>=0;$i--){$date=Carbon::today()->subDays($i);$labels[]=$date->format('M j');$salesSeries[]=(float)Sale::where('status','posted')->whereDate('sale_date',$date)->sum('amount');$expenseSeries[]=(float)Expense::where('status','approved')->whereDate('expense_date',$date)->sum('amount');} return view('dashboard.owner',compact('sales','expenses','profit','roi','labels','salesSeries','expenseSeries','today')); } }
