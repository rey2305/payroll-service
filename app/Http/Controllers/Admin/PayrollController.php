<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();
        return view('admin.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('admin.payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        // ambil attendance sesuai bulan & tahun
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $request->bulan)
            ->whereYear('date', $request->tahun)
            ->get();

        $alpha = $attendances->where('status', 'alpha')->count();

        // potongan 100rb per alpha
        $potongan = $alpha * 100000;

        $gaji_bersih = $employee->gaji_pokok - $potongan;

        Payroll::create([
            'employee_id' => $employee->id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'total_potongan' => $potongan,
            'gaji_bersih' => $gaji_bersih,
        ]);

        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll berhasil dibuat');
    }

    public function show(Payroll $payroll)
    {
        return view('admin.payrolls.show', compact('payroll'));
    }

    public function edit(Payroll $payroll)
    {
        return view('admin.payrolls.edit', compact('payroll'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        $payroll->update($request->only([
            'bulan',
            'tahun',
        ]));

        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll berhasil diupdate');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();

        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll berhasil dihapus');
    }
}