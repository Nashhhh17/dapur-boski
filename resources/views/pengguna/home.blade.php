@extends('layouts.landing')

@section('content')

<!-- Navbar -->
<nav class="bg-[#E07A3F] px-8 py-6 flex items-center justify-between border-b border-black">
  <div class="text-2xl font-extrabold text-black tracking-wide">DAPUR BOSKI</div>
  <ul class="flex gap-8 text-base text-black font-bold uppercase items-center">
    <li><a href="#" class="underline">BERANDA</a></li>
    <li><a href="#" class="underline">TENTANG KAMI</a></li>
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
<section class="bg-[#E07A3F] py-16 flex flex-col md:flex-row justify-between items-center px-8">
  <div class="md:w-1/2">
    <h1 class="text-5xl font-extrabold mb-4 text-[#332A21] leading-tight">Katering Praktis<br/>Rasa Fantastis</h1>
    <p class="text-lg text-[#332A21] mb-5">Dapur Boski adalah katering rumahan yang siap nemenin semua acara kamu.</p>
    <a href="#" class="inline-block bg-[#17643A] text-white px-6 py-3 rounded font-bold shadow-md">PESAN SEKARANG</a>
  </div>
  <div class="md:w-1/2 flex justify-end">
    <img src="{{ asset('assets/images/img-01.png') }}" alt="Hero" class="rounded-full border-8 border-white w-64 h-64 object-cover shadow-lg"/>
  </div>
</section>

<!-- Menu Unggulan -->
<section class="bg-[#F5E9D4] py-16">
  <h2 class="text-3xl font-bold uppercase text-[#332A21] mb-12 px-8">MENU UNGGULAN</h2>
  <div class="px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach($menus as $menu)
    <div class="bg-white p-5 border border-[#332A21] rounded shadow-sm flex flex-col">
      <img src="{{ asset($menu->image) }}" class="h-40 w-full object-cover mb-3 rounded" alt="{{ $menu->name }}"/>
      <h3 class="font-bold text-lg mb-2 text-[#332A21]">{{ $menu->name }}</h3>
      <p class="text-sm text-[#332A21] mb-2">{{ $menu->description }}</p>
      <a href="#" class="font-bold text-sm underline mt-auto">Menu selengkapnya...</a>
    </div>
    @endforeach
  </div>
</section>

<!-- Testimonial -->
<section class="bg-white py-16">
  <h2 class="text-3xl font-bold uppercase text-[#332A21] mb-12 px-8">TESTIMONIAL</h2>
  <div class="px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($testimonials as $testi)
    <div class="bg-[#FDFBF7] p-5 border border-[#332A21] rounded-lg shadow-sm">
      <p class="font-bold mb-1 text-[#332A21]">{{ $testi->name }} - {{ \Carbon\Carbon::parse($testi->date)->format('j F Y') }}</p>
      <div class="flex gap-1 text-yellow-500 mb-2">
        @for($i = 0; $i < $testi->rating; $i++)
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927.316 7.813a1 1 0 0 0 .564 1.705l7.186 1.047 3.204 6.6a1 1 0 0 0 1.805 0l3.204-6.6 7.186-1.047a1 1 0 0 0 .564-1.705L10.951 2.927a1 1 0 0 0-1.902 0z"/></svg>
        @endfor
      </div>
      <p class="text-sm text-[#332A21]">{{ $testi->comment }}</p>
    </div>
    @endforeach
  </div>
  <div class="flex justify-center mt-8">
    <a href="#"
       class="px-6 py-3 border-2 border-[#332A21] bg-white font-bold text-[#332A21] rounded transition hover:bg-[#F5E9D4]">
      + CERITAKAN PENGALAMANMU
    </a>


  </div>
</section>

<!-- Footer -->
<footer class="bg-[#332A21] py-4 text-center text-white text-sm border-t border-[#493B2A] mt-8">
  © 2025, Dapur Boski. All rights reserved.
</footer>

@endsection
