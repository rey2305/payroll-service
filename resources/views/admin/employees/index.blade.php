@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-4">Data Karyawan</h1>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('admin.employees.create') }}" 
   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition">
    
    <span class="text-lg">＋</span>
    <span>Tambah Karyawan</span>

</a>

<div class="mt-4 overflow-x-auto">
<table class="w-full bg-white rounded shadow">

    <tr class="bg-gray-200 text-center">
        <th class="p-2">Nama</th>
        <th class="p-2">NIK</th>
        <th class="p-2">Jabatan</th>
        <th class="p-2">Gaji</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach($employees as $e)
    <tr class="text-center border-t">
        <td class="p-2">{{ $e->nama }}</td>
        <td class="p-2">{{ $e->nik }}</td>
        <td class="p-2">{{ $e->jabatan }}</td>
        <td class="p-2">Rp {{ number_format($e->gaji_pokok) }}</td>
        <td class="p-2 space-x-2">

            <a href="{{ route('admin.employees.edit', $e->id) }}" 
               class="bg-yellow-400 px-3 py-1 rounded">
               Edit
            </a>

            <form action="{{ route('admin.employees.destroy', $e->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 text-white px-3 py-1 rounded">
                    Hapus
                </button>
            </form>

        </td>
    </tr>
    @endforeach

</table>
</div>

@endsection