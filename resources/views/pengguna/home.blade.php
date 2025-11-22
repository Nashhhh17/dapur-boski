@extends('layouts.landing')

@section('content')

<section id="home" class="pt-32 pb-20 bg-primary text-white relative overflow-hidden">
    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 items-center gap-12">
        <div class="space-y-6 relative z-10">
            <span class="text-yellow-300 font-bold tracking-widest text-sm uppercase">Welcome to Dapur Boski</span>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                Katering Praktis <br> <span class="text-slate-900">Rasa Fantastis</span>
            </h1>
            <p class="text-orange-100 text-lg leading-relaxed max-w-md">
                Dapur Boski adalah katering rumahan yang siap nemenin semua acara kamu. 
                Mulai dari Nasi Kotak, Tumpeng, hingga Prasmanan. Higienis & Terjangkau!
            </p>
            <div class="pt-4">
                <a href="#menu" class="btn-green px-8 py-4 rounded shadow-lg font-bold uppercase tracking-wide inline-flex items-center gap-2 transition transform hover:-translate-y-1">
                    Pesan Sekarang <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
        
        <div class="relative flex justify-center">
            <div class="w-72 h-72 md:w-[450px] md:h-[450px] bg-white/20 rounded-full absolute blur-3xl -z-10"></div>
            <img src="{{ asset('assets/images/img-01.png') }}" alt="Hero Image" 
                 class="w-64 h-64 md:w-96 md:h-96 object-cover rounded-full border-8 border-white/30 shadow-2xl hover:scale-105 transition duration-500">
        </div>
    </div>
    
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
        <svg class="relative block w-[calc(100%+1.3px)] h-[50px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-[#FDFBF7]"></path>
        </svg>
    </div>
</section>

<section id="menu" class="py-20 container mx-auto px-6">
    <div class="text-center mb-16">
        <h3 class="text-3xl font-bold text-slate-800 uppercase mb-2">Menu Favorit</h3>
        <div class="w-20 h-1 bg-primary mx-auto rounded"></div>
        <p class="text-slate-500 mt-4">Pilihan menu terbaik yang paling sering dipesan pelanggan.</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($menus as $menu)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-orange-100 hover:shadow-xl transition group">
            <div class="h-48 overflow-hidden relative bg-gray-100">
                @if($menu->image)
                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">
                        <i data-lucide="image" class="w-12 h-12"></i>
                    </div>
                @endif
                <span class="absolute top-3 right-3 bg-primary text-white text-xs font-bold px-2 py-1 rounded">
                    {{ $menu->category }}
                </span>
            </div>
            
            <div class="p-5">
                <h4 class="text-lg font-bold text-slate-800 mb-1">{{ $menu->name }}</h4>
                <p class="text-primary font-bold text-xl mb-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                <p class="text-sm text-slate-500 line-clamp-2 mb-4">{{ $menu->description }}</p>
                
                <div class="flex gap-2">
                    <button onclick="openOrderModal('{{ $menu->id }}', '{{ $menu->name }}')" class="w-full btn-green py-2 rounded font-bold text-sm uppercase shadow">
                        Pesan
                    </button>
                    
                    @if($menu->nutrition_file)
                    <a href="{{ asset('storage/' . $menu->nutrition_file) }}" target="_blank" class="p-2 border border-slate-300 rounded hover:bg-slate-100 text-slate-600" title="Unduh Info Gizi">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section id="testimoni" class="py-20 bg-white relative">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h3 class="text-3xl font-bold text-slate-800 uppercase">Kata Mereka</h3>
            <p class="text-slate-500 mt-2">Apa kata pelanggan tentang masakan Dapur Boski?</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($testimonials as $testi)
            <div class="bg-[#FDFBF7] p-6 rounded-xl border border-orange-100 shadow-sm relative">
                <i data-lucide="quote" class="absolute top-4 right-4 w-8 h-8 text-orange-200 fill-orange-100"></i>
                <div class="flex text-yellow-400 mb-3">
                    @for($i=0; $i < $testi->rating; $i++) <i data-lucide="star" class="w-4 h-4 fill-current"></i> @endfor
                </div>
                <p class="text-slate-600 italic mb-4 text-sm">"{{ $testi->comment }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold text-sm">
                        {{ substr($testi->name, 0, 2) }}
                    </div>
                    <div>
                        <h6 class="font-bold text-slate-800 text-sm">{{ $testi->name }}</h6>
                        <span class="text-xs text-slate-400">{{ $testi->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="contact" class="py-20 bg-darkbrown text-white">
    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <h3 class="text-3xl font-bold text-primary mb-6 uppercase">Tentang Dapur Boski</h3>
            <p class="text-orange-50 mb-4 leading-relaxed">
                Berawal dari dapur sederhana, Dapur Boski tumbuh menjadi layanan katering yang dipercaya banyak pelanggan berkat rasa autentik, porsi pas, dan harga bersahabat.
            </p>
            <h5 class="font-bold text-primary mt-6 mb-2">VISI</h5>
            <p class="text-sm text-orange-50">Menjadi katering rumahan terpercaya yang menghadirkan kehangatan di setiap momen.</p>
            
            <div class="mt-8 space-y-3">
                <div class="flex items-center gap-3">
                    <i data-lucide="phone" class="text-primary"></i> <span>0812-3456-7890 (WhatsApp)</span>
                </div>
                <div class="flex items-center gap-3">
                    <i data-lucide="map-pin" class="text-primary"></i> <span>Jl. Sudimoro 5 No. 21, Malang</span>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-2 rounded-lg shadow-2xl rotate-2 hover:rotate-0 transition duration-500">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.213733379297!2d112.6243!3d-7.9408!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNTYnMjYuOSJTIDExMsKwMzcnMjcuNSJF!5e0!3m2!1sid!2sid!4v1625000000000!5m2!1sid!2sid" 
                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" class="rounded">
            </iframe>
        </div>
    </div>
</section>

<div id="orderModal" class="fixed inset-0 z-[100] hidden bg-black/60 flex items-center justify-center backdrop-blur-sm px-4">
    <div class="bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-primary p-4 flex justify-between items-center text-white">
            <h5 class="font-bold">Form Pemesanan</h5>
            <button onclick="closeOrderModal()" class="hover:text-red-200"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <div class="p-6">
            <form action="{{ route('public.order.store') }}" method="POST">
                @csrf
                <input type="hidden" name="menu_id" id="modalMenuId">
                <input type="hidden" name="menu_name" id="modalMenuName">
                
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Menu Dipilih</label>
                    <input type="text" id="modalMenuDisplay" class="w-full border-b-2 border-slate-200 bg-slate-50 px-3 py-2 font-bold text-slate-700" readonly>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jumlah Porsi</label>
                        <input type="number" name="qty" value="1" min="1" class="w-full border border-slate-300 rounded px-3 py-2 focus:outline-none focus:border-primary" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal Acara</label>
                        <input type="date" name="event_date" class="w-full border border-slate-300 rounded px-3 py-2 focus:outline-none focus:border-primary" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Pemesan</label>
                    <input type="text" name="customer_name" class="w-full border border-slate-300 rounded px-3 py-2 focus:outline-none focus:border-primary" placeholder="Nama Anda" required>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" class="w-full border border-slate-300 rounded px-3 py-2 focus:outline-none focus:border-primary" placeholder="08xxx (Akan dihubungi admin)" required>
                </div>

                <button type="submit" class="w-full btn-green py-3 rounded font-bold uppercase shadow-lg hover:shadow-xl transition">
                    Kirim & Lanjut ke WA <i data-lucide="send" class="w-4 h-4 inline ml-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    function openOrderModal(id, name) {
        document.getElementById('orderModal').classList.remove('hidden');
        document.getElementById('modalMenuId').value = id;
        document.getElementById('modalMenuName').value = name;
        document.getElementById('modalMenuDisplay').value = name;
    }

    function closeOrderModal() {
        document.getElementById('orderModal').classList.add('hidden');
    }
</script>
@endsection