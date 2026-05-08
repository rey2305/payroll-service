@extends('layouts.app')

@section('content')

<h1 class="text-xl font-bold mb-4">📅 Attendance Saya</h1>

<table class="w-full bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Tanggal</th>
        <th class="p-2">Status</th>
    </tr>

    @foreach($attendances as $a)
    <tr>
        <td class="p-2">{{ $a->date }}</td>
        <td class="p-2">{{ ucfirst($a->status) }}</td>
    </tr>
    @endforeach
</table>

@endsection