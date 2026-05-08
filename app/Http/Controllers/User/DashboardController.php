<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Payroll;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $employee = auth()->user()->employee;

        return view('dashboard', [

            'isAdmin' => false,

            'employee' => $employee,

            'attendances' => $employee
                ? Attendance::where('employee_id', $employee->id)
                    ->latest()
                    ->take(5)
                    ->get()
                : [],

            'payrolls' => $employee
                ? Payroll::where('employee_id', $employee->id)
                    ->latest()
                    ->take(5)
                    ->get()
                : [],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK IN
    |--------------------------------------------------------------------------
    */

    public function checkIn()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            return back()->with('error', 'Employee tidak ditemukan');
        }

        $cek = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', now())
            ->first();

        if ($cek) {
            return back()->with('error', 'Kamu sudah check in hari ini');
        }

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => now(),
            'status' => 'hadir',
        ]);

        return back()->with('success', 'Check in berhasil');
    }

    /*
    |--------------------------------------------------------------------------
    | MY ATTENDANCES
    |--------------------------------------------------------------------------
    */

    public function attendances()
    {
        $employee = auth()->user()->employee;

        $attendances = Attendance::where('employee_id', $employee->id)
            ->latest()
            ->get();

        return view('user.attendances', compact('attendances'));
    }

    /*
    |--------------------------------------------------------------------------
    | MY PAYROLLS
    |--------------------------------------------------------------------------
    */

    public function payrolls()
    {
        $employee = auth()->user()->employee;

        $payrolls = Payroll::where('employee_id', $employee->id)
            ->latest()
            ->get();

        return view('user.payrolls', compact('payrolls'));
    }
}