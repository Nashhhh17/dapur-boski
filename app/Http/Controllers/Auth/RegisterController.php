<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    use RegistersUsers;

    public function __construct()
    {
        $this->middleware('guest');
    }

    // LOGIKA PENGALIHAN SETELAH DAFTAR
    protected function redirectTo()
    {
        // Cek kolom 'role' (Sesuai database baru)
        if (Auth::check() && Auth::user()->role === 'admin') {
            return '/home'; // Jika Admin, ke Dashboard
        }

        // Jika User Biasa (Pelanggan), ke Halaman Depan
        return '/'; 
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        // Cukup kirim Nama, Email, Password.
        // Sisanya (role, status, dll) diurus otomatis oleh Model User (fungsi boot)
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}