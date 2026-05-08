@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Tambah Attendance</h1>

    <form method="POST" action="{{ route('admin.attendances.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-semibold">Karyawan</label>
            <select name="employee_id"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                @foreach($employees as $e)
                    <option value="{{ $e->id }}">{{ $e->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1 font-semibold">Tanggal</label>
            <input type="date" name="date"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-semibold">Status</label>
            <select name="status"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <option value="hadir">Hadir</option>
                <option value="izin">Izin</option>
                <option value="alpha">Alpha</option>
            </select>
        </div>

        <div class="flex gap-3 mt-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                Simpan
            </button>

            <a href="{{ route('admin.attendances.index') }}"
                class="bg-gray-300 px-5 py-2 rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection