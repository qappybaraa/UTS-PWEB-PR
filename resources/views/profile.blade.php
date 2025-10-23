@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4">
  <div class="bg-white p-8 rounded-xl shadow text-center">
    <i class="fas fa-user text-4xl text-gray-400 mb-3"></i>
    <h2 class="text-2xl font-bold mb-1">{{ $username ?? 'mahasiswa' }}</h2>
    <p class="text-gray-600 mb-4">Mahasiswa Aktif</p>
    <div class="text-left space-y-2">
      <p><strong>Username:</strong> {{ $username ?? 'Kiky Gallagher' }}</p>
      <p><strong>Peran:</strong> Mahasiswa</p>
      <p><strong>Status:</strong> <span class="text-green-600 font-semibold">Aktif</span></p>
    </div>
  </div>
</div>
@endsection
