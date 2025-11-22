@extends('layouts.app')

@section('content')
    <div class="mb-0 w-screen lg:w-[500px] card shadow-lg border-none shadow-slate-100 relative">
        <div class="!px-10 !py-12 card-body">
            
            <div class="text-center mb-8">
                <a href="#!" class="block">
                    <h2 class="text-3xl font-extrabold text-orange-600 tracking-wider">DAPUR BOSKI</h2>
                    <p class="text-sm text-slate-500 font-medium mt-1">Katering Praktis Rasa Fantastis</p>
                </a>
            </div>

            <div class="text-center">
                <h4 class="mb-1 text-slate-700 dark:text-white font-bold">Buat Akun Baru</h4>
                <p class="text-slate-500 dark:text-zink-200">Daftar sekarang untuk mulai memesan.</p>
            </div>

            <form action="{{ route('register') }}" class="mt-10" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="username-field" class="inline-block mb-2 text-base font-medium">Nama Lengkap</label>
                    <input type="text" name="name" id="username-field" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Masukkan nama Anda" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email-field" class="inline-block mb-2 text-base font-medium">Alamat Email</label>
                    <input type="email" name="email" id="email-field" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Contoh: budi@gmail.com" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="inline-block mb-2 text-base font-medium">Password</label>
                    <input type="password" name="password" id="password" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Buat password aman" required>
                    @error('password')
                        <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="inline-block mb-2 text-base font-medium">Ulangi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Ketik ulang password" required>
                </div>

                <p class="italic text-13 text-slate-500 dark:text-zink-200 mt-4">
                    Dengan mendaftar, Anda menyetujui <a href="#!" class="underline text-orange-500 hover:text-orange-600">Syarat & Ketentuan</a> Dapur Boski.
                </p>

                <div class="mt-8">
                    <button type="submit" class="w-full text-white btn bg-orange-500 border-orange-500 hover:bg-orange-600 hover:border-orange-600 focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 font-bold py-3">
                        DAFTAR SEKARANG
                    </button>
                </div>

                <div class="mt-10 text-center">
                    <p class="mb-0 text-slate-500 dark:text-zink-200">Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-semibold underline transition-all duration-150 ease-linear text-orange-500 hover:text-orange-600"> Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection