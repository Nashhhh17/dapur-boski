@extends('layouts.app')

@section('content')
    <div class="mb-0 w-screen lg:w-[500px] card shadow-lg border-none shadow-slate-100 relative">
        <div class="!px-10 !py-12 card-body">
            
            <div class="text-center mb-8">
                <a href="#!" class="block">
                    <h2 class="text-3xl font-extrabold text-orange-600 tracking-wider">DAPUR BOSKI</h2>
                </a>
            </div>

            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-orange-100 text-orange-500 mb-4">
                    <i data-lucide="mail" class="w-8 h-8"></i>
                </div>
                <h4 class="mb-1 text-slate-700 dark:text-white font-bold">Verifikasi Email Anda</h4>
                <p class="text-slate-500 dark:text-zink-200">Demi keamanan, mohon verifikasi email Anda terlebih dahulu.</p>
            </div>

            @if (session('resent'))
                <div class="px-4 py-3 mb-5 text-sm text-green-500 border border-green-200 rounded-md bg-green-50 dark:bg-green-400/20 dark:border-green-500/50 text-center">
                    Link verifikasi baru telah dikirim ke email Anda. Silakan cek Inbox atau Spam.
                </div>
            @endif

            <div class="text-center text-slate-600 dark:text-zink-200">
                <p class="mb-4">Sebelum melanjutkan, silakan periksa email Anda untuk link verifikasi.</p>
                <p>Jika Anda tidak menerima email tersebut,</p>
            </div>

            <form class="d-inline text-center block mt-4" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="w-full text-white btn bg-orange-500 border-orange-500 hover:bg-orange-600 hover:border-orange-600 focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 font-bold py-2">
                    Kirim Ulang Verifikasi
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-slate-500 hover:text-orange-500 underline">Keluar (Logout)</button>
                </form>
            </div>

        </div>
    </div>
@endsection