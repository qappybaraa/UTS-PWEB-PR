<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() {
        return view('auth.login');
    }

    public function dashboard(Request $request) {
        $username = $request->get('username', 'Mahasiswa');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan() {
        $mahasiswa = [
            ['nama' => 'Farrell Bimo Seno', 'nim' => '222410103004', 'prodi' => 'Informatika'],
            ['nama' => 'Shifa Denta Nayyara', 'nim' => '242410103074', 'prodi' => 'Informatika'],
            ['nama' => 'Karismatun Dwi Khoirunnisa', 'nim' => '242410106008', 'prodi' => 'Biologi'],
            ['nama' => 'Gadis Nabila Hapsari', 'nim' => '262490781187', 'prodi' => 'Keperawatan'],
            ['nama' => 'Tiara Rizky Nazila', 'nim' => '302413903044', 'prodi' => 'Kedokteran'],
            ['nama' => 'Windah Basudara', 'nim' => '168790875443', 'prodi' => 'Televisi dan Perfilman'],
        
        ];
        return view('pengelolaan', compact('mahasiswa'));
    }

    public function profile(Request $request) {
        $username = $request->get('username', 'Mahasiswa');
        return view('profile', compact('username'));
    }
}
