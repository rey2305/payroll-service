@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Karyawan</h1>

    <form method="POST" action="{{ route('admin.employees.update', $employee->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- USER DROPDOWN --}}
        <div>
            <label class="block mb-1 font-semibold">User</label>
            <select name="user_id"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                <option value="">-- Tidak terhubung --</option>

                @foreach($users as $u)
                    <option value="{{ $u->id }}"
                        {{ $employee->user_id == $u->id ? 'selected' : '' }}>
                        {{ $u->name }} ({{ $u->email }})
                    </option>
                @endforeach

            </select>
        </div>

        {{-- NAMA --}}
        <div>
            <label class="block mb-1 font-semibold">Nama</label>
            <input type="text" name="nama" value="{{ $employee->nama }}"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- NIK --}}
        <div>
            <label class="block mb-1 font-semibold">NIK</label>
            <input type="text" name="nik" value="{{ $employee->nik }}"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- JABATAN --}}
        <div>
            <label class="block mb-1 font-semibold">Jabatan</label>
            <input type="text" name="jabatan" value="{{ $employee->jabatan }}"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- GAJI --}}
        <div>
            <label class="block mb-1 font-semibold">Gaji Pokok</label>
            <input type="number" name="gaji_pokok" value="{{ $employee->gaji_pokok }}"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- BUTTON --}}
        <div class="flex gap-3 mt-4">
            <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg shadow">
                Update
            </button>

            <a href="{{ route('admin.employees.index') }}"
                class="bg-gray-300 px-5 py-2 rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection