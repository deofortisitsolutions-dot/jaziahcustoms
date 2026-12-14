<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController as C;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\{AuthController,InventoryController};
use App\Http\Controllers\UserController;
use App\Http\Controllers\BusinessController;
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->name('logout');
Route::middleware('auth')->group(function () {
 Route::get('/',[OwnerDashboardController::class,'index'])->name('dashboard');
 Route::get('/all-businesses',[C::class,'allBusinesses'])->name('dashboard.all-businesses');
 Route::get('/employees',[C::class,'employees'])->name('employees'); Route::post('/employees',[C::class,'storeEmployee'])->name('employees.store');
 Route::get('/attendance',[C::class,'attendance'])->name('attendance'); Route::post('/attendance',[C::class,'storeAttendance'])->name('attendance.store');
 Route::get('/sales',[C::class,'sales'])->name('sales'); Route::post('/sales',[C::class,'storeSale'])->name('sales.store'); Route::post('/sales/{sale}/void',[C::class,'voidSale'])->name('sales.void');
 Route::get('/expenses',[C::class,'expenses'])->name('expenses'); Route::post('/expenses',[C::class,'storeExpense'])->name('expenses.store'); Route::post('/expenses/{expense}/approve',[C::class,'approveExpense'])->name('expenses.approve');
 Route::get('/cash',[C::class,'cash'])->name('cash'); Route::post('/cash',[C::class,'storeCash'])->name('cash.store');
 Route::get('/payroll',[C::class,'payroll'])->name('payroll'); Route::post('/payroll',[C::class,'storePayroll'])->name('payroll.store');
 Route::get('/inventory',[InventoryController::class,'index'])->name('inventory'); Route::post('/inventory/supplies',[InventoryController::class,'storeSupply'])->name('inventory.supplies.store'); Route::get('/inventory/{supply}',[InventoryController::class,'show'])->name('inventory.show'); Route::post('/inventory/{supply}/movements',[InventoryController::class,'storeMovement'])->name('inventory.movements.store');
 Route::get('/users',[UserController::class,'index'])->name('users'); Route::post('/users',[UserController::class,'store'])->name('users.store');
 Route::post('/business/switch',[BusinessController::class,'switch'])->name('business.switch');
 Route::get('/businesses',[BusinessController::class,'index'])->name('businesses');
 Route::post('/businesses',[BusinessController::class,'store'])->name('businesses.store');
});
