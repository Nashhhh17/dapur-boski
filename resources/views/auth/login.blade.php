@extends('layouts.app')

@section('content')
    <div class="mb-0 w-screen lg:mx-auto lg:w-[500px] card shadow-lg border-none shadow-slate-100 relative">
        <div class="!px-10 !py-12 card-body">
            
            <div class="text-center mb-8">
                <a href="#!" class="block">
                    <h2 class="text-3xl font-extrabold text-orange-600 tracking-wider">DAPUR BOSKI</h2>
                    <p class="text-sm text-slate-500 font-medium mt-1">Katering Praktis Rasa Fantastis</p>
                </a>
            </div>

            <div class="text-center">
                <h4 class="mb-1 text-slate-700 dark:text-white font-bold">Selamat Datang!</h4>
                <p class="text-slate-500 dark:text-zink-200">Silakan masuk untuk memesan katering.</p>
            </div>

            <form action="{{ route('login') }}" class="mt-10" id="loginForm" method="POST">
                @csrf
                
                @if($errors->any())
                <div class="px-4 py-3 mb-3 text-sm text-red-500 border border-red-200 rounded-md bg-red-50 dark:bg-red-400/20 dark:border-red-500/50">
                    <strong>Gagal Masuk!</strong> Email atau password salah.
                </div>
                @endif

                <div class="mb-3">
                    <label for="email" class="inline-block mb-2 text-base font-medium">Email</label>
                    <input type="email" id="email" name="email" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Masukkan email..." value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                    <input type="password" id="password" name="password" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Masukkan password..." required>
                    @error('password')
                        <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2">
                        <input id="checkboxDefault1" class="border rounded-sm appearance-none size-4 bg-slate-100 border-slate-200 checked:bg-custom-500 checked:border-custom-500 cursor-pointer" type="checkbox" name="remember">
                        <label for="checkboxDefault1" class="inline-block text-base font-medium align-middle cursor-pointer">Ingat Saya</label>
                    </div>
                    {{-- <a href="{{ route('password.request') }}" class="text-sm text-slate-500 hover:text-orange-500 underline">Lupa Password?</a> --}}
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full text-white btn bg-orange-500 border-orange-500 hover:bg-orange-600 hover:border-orange-600 focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 font-bold py-3">
                        MASUK
                    </button>
                </div>

                <div class="mt-10 text-center">
                    <p class="mb-0 text-slate-500 dark:text-zink-200">Belum punya akun? 
                        <a href="{{ route('register') }}" class="font-semibold underline transition-all duration-150 ease-linear text-orange-500 hover:text-orange-600"> Daftar Sekarang</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection