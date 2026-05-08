<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('user')->latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        $users = User::all(); // 🔥 ambil user
        return view('admin.employees.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable',
            'nama' => 'required',
            'nik' => 'required',
            'jabatan' => 'required',
            'gaji_pokok' => 'required|numeric',
        ]);

        Employee::create([
            'user_id' => $request->user_id, // 🔥 CONNECT DI SINI
            'nama' => $request->nama,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'gaji_pokok' => $request->gaji_pokok,
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Berhasil tambah karyawan');
    }

    public function edit(Employee $employee)
    {
        $users = User::all();
        return view('admin.employees.edit', compact('employee', 'users'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'user_id' => 'nullable',
            'nama' => 'required',
            'nik' => 'required',
            'jabatan' => 'required',
            'gaji_pokok' => 'required|numeric',
        ]);

        $employee->update([
            'user_id' => $request->user_id,
            'nama' => $request->nama,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'gaji_pokok' => $request->gaji_pokok,
        ]);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Berhasil update');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Berhasil hapus');
    }
}