@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Generate Payroll</h1>

    <form method="POST" action="{{ route('admin.payrolls.store') }}" class="space-y-4">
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
            <label class="block mb-1 font-semibold">Bulan</label>
            <input type="number" name="bulan"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-semibold">Tahun</label>
            <input type="number" name="tahun"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex gap-3 mt-4">
            <button class="bg-green-600 hover:bg-green-700 text-blue px-5 py-2 rounded-lg shadow">
                Generate
            </button>

            <a href="{{ route('admin.payrolls.index') }}"
                class="bg-gray-300 px-5 py-2 rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection