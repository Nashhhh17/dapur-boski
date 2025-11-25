@extends('layouts.landing')

@section('content')

<!-- LOOP KATEGORI & MENU -->
<div class="pt-24">
@foreach($categories as $cat)
<section class="bg-[#F5E9D4] py-8 px-8">
  <h2 class="text-3xl font-bold uppercase text-[#332A21] mb-10">{{ $cat }}</h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach($menus_by_category[$cat] as $menu)
      <div class="bg-white p-5 border border-[#332A21] rounded shadow-sm flex flex-col h-full">
        <img src="{{ asset($menu->image) }}" class="h-40 w-full object-cover mb-3 rounded" alt="{{ $menu->name }}"/>
        <h3 class="font-bold text-lg mb-1 text-[#332A21]">{{ $menu->name }}</h3>
        <div class="font-bold mb-2 text-black">Rp {{ number_format($menu->price,0,',','.') }}/porsi</div>
        <p class="text-sm text-[#332A21] mb-auto">{{ $menu->description }}</p>
      </div>
    @endforeach
  </div>
</section>
@endforeach
</div>

<!-- Footer -->
<footer class="bg-[#332A21] py-4 text-center text-white text-sm border-t border-[#493B2A] mt-8">
  © 2025, Dapur Boski. All rights reserved.
</footer>
@endsection
