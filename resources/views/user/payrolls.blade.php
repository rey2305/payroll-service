@extends('layouts.app')

@section('content')

<h1 class="text-xl font-bold mb-4">💰 Gaji Saya</h1>

<table class="w-full bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Bulan</th>
        <th class="p-2">Tahun</th>
        <th class="p-2">Gaji</th>
    </tr>

    @foreach($payrolls as $p)
    <tr>
        <td class="p-2">{{ $p->bulan }}</td>
        <td class="p-2">{{ $p->tahun }}</td>
        <td class="p-2 text-green-600 font-bold">
            Rp {{ number_format($p->gaji_bersih) }}
        </td>
    </tr>
    @endforeach
</table>

@endsection