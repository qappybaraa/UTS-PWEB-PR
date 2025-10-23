<nav class="bg-white shadow px-6 py-3 flex justify-between">
  <h1 class="text-xl font-bold text-blue-600">MAHASISWA BERPRESTASI</h1>
  <div class="space-x-4">
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <a href="{{ route('pengelolaan') }}" class="hover:text-blue-600">Pengelolaan</a>
    <a href="{{ route('profile') }}" class="hover:text-blue-600">Profile</a>
    <a href="{{ route('login') }}" class="text-red-600 hover:text-red-800">Logout</a>
  </div>
</nav>
