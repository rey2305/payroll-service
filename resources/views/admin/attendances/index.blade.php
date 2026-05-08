@extends('layouts.admin')

@section('content')

<div class="p-6 bg-white rounded-xl shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Data Attendance</h1>

        <a href="{{ route('admin.attendances.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
           + Tambah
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
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($attendances as $a)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">{{ $a->employee->nama }}</td>
                    <td class="p-3">{{ $a->date }}</td>
                    <td class="p-3">
                        @if($a->status == 'hadir')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded">Hadir</span>
                        @elseif($a->status == 'izin')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Izin</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded">Alpha</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-4 text-gray-500">
                        Belum ada data attendance
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection