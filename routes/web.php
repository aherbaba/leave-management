<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveFormController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('auth.login');
});

// Breeze Middleware Setup
Route::middleware('auth')->group(function () {

    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //First page user will see after logged-in successfully
    Route::get('/dashboard', function () {
        return view('pages.leave-form');
    })->middleware(['auth', 'verified'])->name('dashboard');
    // leave page
    Route::get('/leave-form',[LeaveFormController::class,'index'])->name('leave.form.page');
    // leave submit
    Route::post('/leave-submit',[LeaveFormController::class,'store'])->name('leave.form.store'); 
    // Leave Report
    Route::get('/leave-report',[LeaveFormController::class,'show'])->name('leave.report');

    // employee details page
    Route::get('/employee-details',[EmployeeController::class,'index'])->name('employee.details');
    // add employee
    Route::post('/employee/store',[EmployeeController::class,'store'])->name('employee.store');
    // delete employee
    Route::delete('/employee/delete/{id}',[EmployeeController::class,'destroy'])->name('employee.delete');
    // edit/update employee
    Route::post('/employee/update',[EmployeeController::class,'update'])->name('employee.update');
});

// Route::middleware('signed')->group(function (){
    // leave approv and reject / Admin 
    Route::get('/approve/{id}',[AdminController::class,'approveView'])->name('leave.approve.view');
    Route::post('/approve/{id}',[AdminController::class,'approve'])->name('leave.approve');

    Route::get('/reject/{id}',[AdminController::class,'rejectView'])->name('leave.reject.view');
    Route::post('/reject/{id}',[AdminController::class,'reject'])->name('leave.reject');
// });

require __DIR__ . '/auth.php';
