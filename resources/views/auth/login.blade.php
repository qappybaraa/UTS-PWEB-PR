@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center py-20">
  <form action="{{ route('dashboard') }}" method="get" class="bg-white p-8 rounded-xl shadow w-96">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>
    <label class="block mb-2">Username</label>
    <input type="text" name="username" required class="w-full border px-3 py-2 mb-4 rounded">
    <label class="block mb-2">Password</label>
    <input type="password" name="password" required class="w-full border px-3 py-2 mb-4 rounded">
    <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Masuk</button>
  </form>
</div>
@endsection
