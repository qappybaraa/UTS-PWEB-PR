@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-6">Selamat Datang, {{ $username }}!</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-500 text-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold">Aktivitas Hari Ini</h2>
            <p class="mt-2 text-2xl font-bold">{{ rand(10, 100) }}</p>
        </div>
        <div class="bg-green-500 text-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold">Total Login</h2>
            <p class="mt-2 text-2xl font-bold">{{ rand(5, 50) }}</p>
        </div>
        <div class="bg-purple-500 text-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold">Waktu Aktif</h2>
            <p class="mt-2 text-2xl font-bold">{{ rand(1, 10) }} jam</p>
        </div>
    </div>
</div>
@endsection
