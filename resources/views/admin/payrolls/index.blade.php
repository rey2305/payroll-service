@extends('layouts.admin')

@section('content')

<div class="p-6 bg-white rounded-xl shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Data Payroll</h1>

        <a href="{{ route('admin.payrolls.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow transition">
           + Generate Gaji
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-center border rounded-lg overflow-hidden">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Bulan</th>
                    <th class="p-3">Tahun</th>
                    <th class="p-3">Gaji Bersih</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payrolls as $p)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ $p->employee->nama }}</td>
                    <td class="p-3">{{ $p->bulan }}</td>
                    <td class="p-3">{{ $p->tahun }}</td>
                    <td class="p-3">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded font-semibold">
                            Rp {{ number_format($p->gaji_bersih) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-4 text-gray-500">
                        Belum ada data payroll
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection