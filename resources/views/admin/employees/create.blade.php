@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Tambah Karyawan</h1>

    <form method="POST" action="{{ route('admin.employees.store') }}" class="space-y-4">
        @csrf

        {{-- USER DROPDOWN --}}
        <div>
            <label class="block mb-1 font-semibold">User (Opsional)</label>
            <select name="user_id"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                <option value="">-- Tidak terhubung --</option>

                @foreach($users as $u)
                    <option value="{{ $u->id }}">
                        {{ $u->name }} ({{ $u->email }})
                    </option>
                @endforeach

            </select>
        </div>

        {{-- NAMA --}}
        <div>
            <label class="block mb-1 font-semibold">Nama</label>
            <input type="text" name="nama"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- NIK --}}
        <div>
            <label class="block mb-1 font-semibold">NIK</label>
            <input type="text" name="nik"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- JABATAN --}}
        <div>
            <label class="block mb-1 font-semibold">Jabatan</label>
            <input type="text" name="jabatan"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- GAJI --}}
        <div>
            <label class="block mb-1 font-semibold">Gaji Pokok</label>
            <input type="number" name="gaji_pokok"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- BUTTON --}}
        <div class="flex gap-3 mt-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                Simpan
            </button>

            <a href="{{ route('admin.employees.index') }}"
                class="bg-gray-300 px-5 py-2 rounded-lg">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection