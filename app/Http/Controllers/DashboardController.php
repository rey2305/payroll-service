<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ADMIN
        if ($user->role === 'admin') {

            return view('dashboard', [

                'isAdmin' => true,

                'totalEmployees' => Employee::count(),

                'totalAttendances' => Attendance::count(),

                'totalPayrolls' => Payroll::count(),

                'hadir' => Attendance::where('status', 'hadir')->count(),

                'izin' => Attendance::where('status', 'izin')->count(),

                'alpha' => Attendance::where('status', 'alpha')->count(),

            ]);
        }

        // USER
        $employee = $user->employee;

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
        $user = auth()->user();

        $employee = $user->employee;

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

    public function myAttendances()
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

    public function myPayrolls()
    {
        $employee = auth()->user()->employee;

        $payrolls = Payroll::where('employee_id', $employee->id)
            ->latest()
            ->get();

        return view('user.payrolls', compact('payrolls'));
    }
}