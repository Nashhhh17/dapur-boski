@extends('layouts.landing')

@section('content')

<!-- Navbar (bisa include partial agar konsisten dengan Home) -->
<nav class="bg-[#E07A3F] px-8 py-6 flex items-center justify-between border-b border-black">
  <div class="text-2xl font-extrabold text-black tracking-wide">DAPUR BOSKI</div>
  <ul class="flex gap-8 text-base text-black font-bold uppercase items-center">
    <li><a href="{{ route('landing') }}">BERANDA</a></li>
    <li><a href="{{ route('tentang') }}" class="underline">TENTANG KAMI</a></li>
    <li><a href="#">MENU</a></li>
    <li><a href="#">CONTACT</a></li>
    <li>
      <button>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <circle cx="11" cy="11" r="8" stroke-width="2"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"/>
        </svg>
      </button>
    </li>
  </ul>
</nav>

<!-- Hero Section -->
<section class="bg-[#E07A3F] flex flex-col md:flex-row items-center px-8 py-16">
  <div class="md:w-1/2">
    <h1 class="text-5xl font-extrabold mb-4 text-[#332A21] leading-tight">Katering Praktis<br/>Rasa Fantastis</h1>
    <p class="text-lg text-[#332A21] mb-6">Dapur Boski lahir dari semangat menghadirkan hidangan rumahan yang lezat, higienis, dan penuh kehangatan untuk setiap momen spesial.</p>
    <a href="#" class="inline-block bg-[#17643A] text-white px-6 py-3 rounded font-bold shadow-md">PESAN SEKARANG</a>
  </div>
  <div class="md:w-1/2 flex justify-end">
    <img src="{{ asset('assets/images/hero-tentangkami.png') }}" alt="Hero" class="w-80 lg:w-96 object-cover"/>
  </div>
</section>

<!-- Bagian Kisah & Gambar Dapur -->
<section class="bg-[#DCE0DE] px-8 py-14 md:flex md:items-stretch gap-x-8">
  <div class="md:w-2/5 flex items-end">
    <img src="{{ asset('assets/images/dapur-kisah.jpg') }}" alt="Kisah Dapur" class="w-full object-cover rounded"/>
  </div>
  <div class="md:w-3/5 flex flex-col justify-center ml-24 pl-8">
    <h2 class="text-2xl font-bold text-[#332A21] mb-4 uppercase">KISAH PERJALANAN KAMI</h2>
    <div class="max-w-lg w-full">
      <p class="text-[#332A21] mb-6">
        Berawal dari dapur sederhana, Dapur Boski tumbuh menjadi layanan katering yang dipercaya banyak pelanggan berkat rasa autentik, porsi pas, dan harga bersahabat.
      </p>
      <p class="text-[#332A21]">
        Dengan slogan “Katering Praktis Rasa Fantastis”, Dapur Boski siap menjadi pilihan utama untuk makan siang kantor, acara keluarga, hingga pesta spesial, membuat setiap momen terasa lebih istimewa.
      </p>
    </div>
  </div>
</section>



<!-- Visi Misi -->
<section class="bg-[#F5E9D4] px-8 py-10 grid grid-cols-1 md:grid-cols-2 gap-7">
  <div class="border border-[#332A21] p-6">
    <h3 class="font-bold uppercase text-[#332A21] text-center mb-2">VISI</h3>
    <p class="text-[#332A21] text-center">Menjadi katering rumahan terpercaya yang menghadirkan hidangan lezat, higienis, dan memudahkan setiap orang merayakan momen spesial.</p>
  </div>
  <div class="border border-[#332A21] p-6">
    <h3 class="font-bold uppercase text-[#332A21] text-center mb-2">MISI</h3>
    <p class="text-[#332A21] text-center">Menyajikan hidangan lezat dan berkualitas untuk semua acara.<br/>Memberikan pelayanan ramah dan terpercaya bagi pelanggan.</p>
  </div>
</section>

<!-- Jenis Menu & Cara Penyajian -->
<section class="bg-[#F5E9D4] px-8 pt-10 pb-16">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div>
      <h3 class="font-bold text-[#332A21] text-lg mb-2">Jenis Menu</h3>
      <div class="flex gap-6 mt-5">
        <!-- loop untuk gambar dan nama menu -->
        <div class="flex flex-col items-center">
          <img src="{{ asset('assets/images/menu-tradisional.png') }}" class="h-20 w-20 rounded-full border border-[#332A21] mb-2" alt="Tradisional"/>
          <span class="text-[#332A21] font-semibold">Tradisional</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="{{ asset('assets/images/menu-modern.png') }}" class="h-20 w-20 rounded-full border border-[#332A21] mb-2" alt="Modern"/>
          <span class="text-[#332A21] font-semibold">Modern</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="{{ asset('assets/images/menu-kustom.png') }}" class="h-20 w-20 rounded-full border border-[#332A21] mb-2" alt="Kustom"/>
          <span class="text-[#332A21] font-semibold">Kustom</span>
        </div>
      </div>
    </div>
    <div>
      <h3 class="font-bold text-[#332A21] text-lg mb-2">Cara Penyajian</h3>
      <div class="flex gap-6 mt-5">
        <!-- loop untuk gambar dan jenis penyajian -->
        <div class="flex flex-col items-center">
          <img src="{{ asset('assets/images/saji-prasmanan.png') }}" class="h-20 w-20 rounded-full border border-[#332A21] mb-2" alt="Prasmanan"/>
          <span class="text-[#332A21] font-semibold">Prasmanan</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="{{ asset('assets/images/saji-box.png') }}" class="h-20 w-20 rounded-full border border-[#332A21] mb-2" alt="Dalam Box"/>
          <span class="text-[#332A21] font-semibold">Dalam Box</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="{{ asset('assets/images/saji-tumpeng.png') }}" class="h-20 w-20 rounded-full border border-[#332A21] mb-2" alt="Aneka Tumpeng"/>
          <span class="text-[#332A21] font-semibold">Aneka Tumpeng</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-[#332A21] py-4 text-center text-white text-sm border-t border-[#493B2A] mt-8">
  © 2025, Dapur Boski. All rights reserved.
</footer>
@endsection
