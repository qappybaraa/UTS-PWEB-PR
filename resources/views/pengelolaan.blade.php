@extends('layouts.app')

@section('title', 'Pengelolaan Data')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
  <h2 class="text-2xl font-bold mb-6">Daftar Data Mahasiswa</h2>
  <table class="min-w-full bg-white rounded-xl shadow overflow-hidden">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-2 text-left">No</th>
        <th class="px-4 py-2 text-left">Nama</th>
        <th class="px-4 py-2 text-left">NIM</th>
        <th class="px-4 py-2 text-left">Program Studi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($mahasiswa as $i => $m)
      <tr class="border-t">
        <td class="px-4 py-2">{{ $i + 1 }}</td>
        <td class="px-4 py-2">{{ $m['nama'] }}</td>
        <td class="px-4 py-2">{{ $m['nim'] }}</td>
        <td class="px-4 py-2">{{ $m['prodi'] }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
