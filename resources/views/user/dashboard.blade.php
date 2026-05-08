@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto p-4 space-y-6">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-6 rounded-xl shadow">
        <h1 class="text-2xl font-bold">👋 Halo, {{ auth()->user()->name }}</h1>
        <p class="text-sm opacity-90">Selamat datang di dashboard kamu</p>
    </div>

    <!-- PROFIL -->
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">

        <h2 class="text-lg font-bold mb-4 border-b pb-2">👤 Profil Karyawan</h2>

        @if($employee)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                <div>
                    <p class="text-gray-500">Nama</p>
                    <p class="font-semibold text-lg">{{ $employee->nama }}</p>
                </div>

                <div>
                    <p class="text-gray-500">NIK</p>
                    <p class="font-semibold">{{ $employee->nik }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Jabatan</p>
                    <p class="font-semibold">{{ $employee->jabatan }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Gaji Pokok</p>
                    <p class="font-bold text-green-600 text-lg">
                        Rp {{ number_format($employee->gaji_pokok) }}
                    </p>
                </div>

            </div>
        @else
            <div class="bg-red-100 text-red-600 p-4 rounded">
                ⚠️ Akun ini belum terhubung ke data karyawan
            </div>
        @endif

    </div>

    <!-- MENU -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <a href="{{ route('user.attendances') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white p-5 rounded-xl shadow transition">
            <h3 class="text-lg font-bold">📅 Attendance</h3>
            <p class="text-sm opacity-90">Lihat kehadiran kamu</p>
        </a>

        <a href="{{ route('user.payrolls') }}"
           class="bg-green-500 hover:bg-green-600 text-white p-5 rounded-xl shadow transition">
            <h3 class="text-lg font-bold">💰 Payroll</h3>
            <p class="text-sm opacity-90">Lihat riwayat gaji</p>
        </a>

    </div>

</div>

@endsection