@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    <!-- HERO -->
    <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-3xl p-8 text-white shadow-xl">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>
                <p class="text-indigo-100 text-sm uppercase tracking-widest">
                    Payroll Service 2
                </p>

                <h1 class="text-4xl font-black mt-2">
                    Welcome back, {{ auth()->user()->name }} 👋
                </h1>

                <p class="text-indigo-100 mt-3 max-w-2xl">
                    Manage employee attendance, payroll records, and HR activities in one place.
                </p>
            </div>

            <div class="flex gap-3 flex-wrap">

                <a href="{{ route('admin.employees.create') }}"
                   class="bg-white text-indigo-600 px-5 py-3 rounded-2xl font-semibold shadow hover:scale-105 transition">

                    + Employee
                </a>

                <a href="{{ route('admin.attendances.create') }}"
                   class="bg-emerald-500 text-white px-5 py-3 rounded-2xl font-semibold shadow hover:scale-105 transition">

                    + Attendance
                </a>

                <a href="{{ route('admin.payrolls.create') }}"
                   class="bg-yellow-400 text-black px-5 py-3 rounded-2xl font-semibold shadow hover:scale-105 transition">

                    + Payroll
                </a>

            </div>

        </div>

    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- EMPLOYEE -->
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">

            <div class="flex justify-between items-start">

                <div>

                    <p class="text-gray-500 font-medium">
                        Total Employees
                    </p>

                    <h2 class="text-5xl font-black mt-4 text-gray-800">
                        {{ $totalEmployees }}
                    </h2>

                </div>

                <div class="bg-blue-100 text-blue-600 p-4 rounded-2xl text-3xl">
                    👥
                </div>

            </div>

        </div>

        <!-- ATTENDANCE -->
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">

            <div class="flex justify-between items-start">

                <div>

                    <p class="text-gray-500 font-medium">
                        Attendance Data
                    </p>

                    <h2 class="text-5xl font-black mt-4 text-gray-800">
                        {{ $totalAttendances }}
                    </h2>

                </div>

                <div class="bg-emerald-100 text-emerald-600 p-4 rounded-2xl text-3xl">
                    📅
                </div>

            </div>

        </div>

        <!-- PAYROLL -->
        <div class="bg-white rounded-3xl p-6 shadow-lg border border-gray-100">

            <div class="flex justify-between items-start">

                <div>

                    <p class="text-gray-500 font-medium">
                        Payroll Records
                    </p>

                    <h2 class="text-5xl font-black mt-4 text-gray-800">
                        {{ $totalPayrolls }}
                    </h2>

                </div>

                <div class="bg-yellow-100 text-yellow-600 p-4 rounded-2xl text-3xl">
                    💰
                </div>

            </div>

        </div>

    </div>

    <!-- QUICK MENU -->
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-7">

        <div class="flex items-center justify-between mb-6">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Quick Access
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Fast navigation for HR management
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

            <a href="{{ route('admin.employees.index') }}"
               class="group bg-[#f8fafc] hover:bg-indigo-600 rounded-2xl p-6 transition shadow-sm">

                <div class="text-4xl mb-4">
                    👤
                </div>

                <h3 class="font-bold text-lg text-gray-800 group-hover:text-white">
                    Employees
                </h3>

                <p class="text-sm text-gray-500 mt-2 group-hover:text-indigo-100">
                    Manage employee data
                </p>

            </a>

            <a href="{{ route('admin.attendances.index') }}"
               class="group bg-[#f8fafc] hover:bg-emerald-600 rounded-2xl p-6 transition shadow-sm">

                <div class="text-4xl mb-4">
                    📅
                </div>

                <h3 class="font-bold text-lg text-gray-800 group-hover:text-white">
                    Attendance
                </h3>

                <p class="text-sm text-gray-500 mt-2 group-hover:text-emerald-100">
                    Attendance management
                </p>

            </a>

            <a href="{{ route('admin.payrolls.index') }}"
               class="group bg-[#f8fafc] hover:bg-yellow-500 rounded-2xl p-6 transition shadow-sm">

                <div class="text-4xl mb-4">
                    💵
                </div>

                <h3 class="font-bold text-lg text-gray-800 group-hover:text-white">
                    Payroll
                </h3>

                <p class="text-sm text-gray-500 mt-2 group-hover:text-yellow-100">
                    Salary & payroll data
                </p>

            </a>

            <a href="/dashboard"
               class="group bg-[#f8fafc] hover:bg-gray-900 rounded-2xl p-6 transition shadow-sm">

                <div class="text-4xl mb-4">
                    ⚡
                </div>

                <h3 class="font-bold text-lg text-gray-800 group-hover:text-white">
                    Main Dashboard
                </h3>

                <p class="text-sm text-gray-500 mt-2 group-hover:text-gray-300">
                    System overview
                </p>

            </a>

        </div>

    </div>

    <!-- ATTENDANCE SUMMARY -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-emerald-500 rounded-3xl p-7 text-white shadow-lg">

            <p class="uppercase text-sm opacity-80">
                Present
            </p>

            <h2 class="text-6xl font-black mt-3">
                {{ $hadir }}
            </h2>

        </div>

        <div class="bg-yellow-400 rounded-3xl p-7 text-black shadow-lg">

            <p class="uppercase text-sm opacity-70">
                Leave
            </p>

            <h2 class="text-6xl font-black mt-3">
                {{ $izin }}
            </h2>

        </div>

        <div class="bg-red-500 rounded-3xl p-7 text-white shadow-lg">

            <p class="uppercase text-sm opacity-80">
                Alpha
            </p>

            <h2 class="text-6xl font-black mt-3">
                {{ $alpha }}
            </h2>

        </div>

    </div>

    <!-- FOOTER -->
    <div class="text-center text-gray-500 text-sm pt-2">

        Crafted with ☕ by Rynn

    </div>

</div>

@endsectionx