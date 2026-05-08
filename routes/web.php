<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\PayrollController;

use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MAIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | USER FEATURES
    |--------------------------------------------------------------------------
    */

    Route::get('/my-attendances', [DashboardController::class, 'myAttendances'])
        ->name('my.attendances');

    Route::get('/my-payrolls', [DashboardController::class, 'myPayrolls'])
        ->name('my.payrolls');

    Route::post('/attendance/checkin', [DashboardController::class, 'checkIn'])
        ->name('attendance.checkin');
        Route::get('/my-attendances', [DashboardController::class, 'myAttendances'])
    ->name('my.attendances');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->middleware(['admin'])
        ->name('admin.')
        ->group(function () {

            Route::resource('employees', EmployeeController::class);

            Route::resource('attendances', AttendanceController::class);

            Route::resource('payrolls', PayrollController::class);

        });

});

require __DIR__.'/auth.php';