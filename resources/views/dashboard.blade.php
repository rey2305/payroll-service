@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- ADMIN --}}
    @if(auth()->user()->role === 'admin')

    <div class="bg-slate-900 rounded-3xl p-8 text-white shadow-2xl">

        <div class="flex items-center justify-between">

            <div>
                <h1 class="text-4xl font-bold">
                    HR Dashboard ⚡
                </h1>

                <p class="text-slate-400 mt-2">
                    Welcome back, {{ auth()->user()->name }}
                </p>
            </div>

            <div class="bg-blue-600 px-5 py-3 rounded-2xl">
                Admin Panel
            </div>

        </div>

    </div>

    <div class="grid md:grid-cols-3 gap-6">

        <div class="bg-blue-600 p-6 rounded-3xl text-white shadow-xl">
            <p>Total Employees</p>

            <h2 class="text-5xl font-bold mt-3">
                {{ \App\Models\Employee::count() }}
            </h2>
        </div>

        <div class="bg-emerald-600 p-6 rounded-3xl text-white shadow-xl">
            <p>Total Attendances</p>

            <h2 class="text-5xl font-bold mt-3">
                {{ \App\Models\Attendance::count() }}
            </h2>
        </div>

        <div class="bg-purple-600 p-6 rounded-3xl text-white shadow-xl">
            <p>Total Payrolls</p>

            <h2 class="text-5xl font-bold mt-3">
                {{ \App\Models\Payroll::count() }}
            </h2>
        </div>

    </div>

    <div class="grid md:grid-cols-4 gap-5">

        <a href="/admin/employees"
           class="bg-slate-900 hover:bg-blue-600 transition p-6 rounded-3xl text-white shadow-xl">

            <div class="text-5xl mb-4">👥</div>

            <h2 class="text-2xl font-bold">
                Employees
            </h2>

            <p class="text-slate-400 mt-2">
                Manage employee
            </p>

        </a>

        <a href="/admin/attendances"
           class="bg-slate-900 hover:bg-emerald-600 transition p-6 rounded-3xl text-white shadow-xl">

            <div class="text-5xl mb-4">📅</div>

            <h2 class="text-2xl font-bold">
                Attendance
            </h2>

            <p class="text-slate-400 mt-2">
                Check attendance
            </p>

        </a>

        <a href="/admin/payrolls"
           class="bg-slate-900 hover:bg-purple-600 transition p-6 rounded-3xl text-white shadow-xl">

            <div class="text-5xl mb-4">💰</div>

            <h2 class="text-2xl font-bold">
                Payroll
            </h2>

            <p class="text-slate-400 mt-2">
                Salary system
            </p>

        </a>

        <a href="/admin/employees/create"
           class="bg-slate-900 hover:bg-pink-600 transition p-6 rounded-3xl text-white shadow-xl">

            <div class="text-5xl mb-4">➕</div>

            <h2 class="text-2xl font-bold">
                Add Employee
            </h2>

            <p class="text-slate-400 mt-2">
                Create new employee
            </p>

        </a>

    </div>

    {{-- USER --}}
    @else

    @php
        $employee = auth()->user()->employee;
    @endphp

    <div class="bg-slate-900 rounded-3xl p-8 text-white shadow-2xl">

        <h1 class="text-4xl font-bold">
            User Dashboard 👋
        </h1>

        <p class="text-slate-400 mt-2">
            Welcome back, {{ auth()->user()->name }}
        </p>

    </div>

    @if($employee)

    <div class="grid md:grid-cols-3 gap-6">

        <div class="bg-slate-900 p-6 rounded-3xl text-white">
            <p class="text-slate-400">Nama</p>

            <h2 class="text-2xl font-bold mt-2">
                {{ $employee->nama }}
            </h2>
        </div>

        <div class="bg-slate-900 p-6 rounded-3xl text-white">
            <p class="text-slate-400">Jabatan</p>

            <h2 class="text-2xl font-bold mt-2">
                {{ $employee->jabatan }}
            </h2>
        </div>

        <div class="bg-slate-900 p-6 rounded-3xl text-white">
            <p class="text-slate-400">Gaji</p>

            <h2 class="text-2xl font-bold mt-2">
                Rp {{ number_format($employee->gaji_pokok) }}
            </h2>
        </div>

    </div>

    <div class="bg-slate-900 p-8 rounded-3xl shadow-2xl">

        <h2 class="text-2xl font-bold text-white mb-6">
            Attendance
        </h2>

        <form action="{{ route('attendance.checkin') }}" method="POST">
            @csrf

            <button
                class="bg-emerald-500 hover:bg-emerald-600 transition px-8 py-4 rounded-2xl text-white font-bold text-lg shadow-xl">
                Check In Hari Ini
            </button>
        </form>

    </div>

    @else

    <div class="bg-red-500 text-white p-6 rounded-3xl">
        Akun belum terhubung ke employee
    </div>

    @endif

    @endif

</div>

@endsection