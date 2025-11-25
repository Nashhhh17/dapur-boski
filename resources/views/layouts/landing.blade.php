<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>Dapur Boski - Katering Praktis Rasa Fantastis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #000000ff; }
        .bg-primary { background-color: #E88B45; }
        .text-primary { color: #E88B45; }
        .bg-darkbrown { background-color: #4A3B32; }
        .btn-green { background-color: #1F5D42; color: white; }
        .btn-green:hover { background-color: #164230; }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <nav class="fixed top-0 w-full z-50 transition-all duration-300 bg-primary shadow-md" id="navbar">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-extrabold text-black tracking-wider uppercase flex items-center gap-2">
                <img src="{{ asset('assets/images/favicon.png') }}" class="h-8 w-auto bg-white rounded-full p-1" alt="DB">
                DAPUR BOSKI
            </a>
            
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-black uppercase tracking-wide">
                <a href="" class="hover:text-yellow-200 transition">Beranda</a>
                <a href="{{ route('tentang') }}" class="hover:text-yellow-200 transition">Tentang Kami</a>
                <a href="{{ route('menu') }}" class="hover:text-yellow-200 transition">Menu</a>
                <a href="#testimoni" class="hover:text-yellow-200 transition">Testimoni</a>
                <a href="{{ route('contact') }}" class="hover:text-yellow-200 transition">Contact</a>
            </div>

            <a href="{{ route('login') }}" class="md:hidden text-white font-bold border border-white px-3 py-1 rounded">
                LOGIN
            </a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-darkbrown text-orange-100 py-10 border-t-4 border-primary">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-primary mb-2">DAPUR BOSKI</h2>
            <p class="text-sm mb-6">Katering Praktis Rasa Fantastis. Melayani sepenuh hati.</p>
            <div class="flex justify-center gap-4 mb-8">
                <a href="#" class="p-2 bg-white/10 rounded-full hover:bg-primary transition"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                <a href="#" class="p-2 bg-white/10 rounded-full hover:bg-primary transition"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                <a href="#" class="p-2 bg-white/10 rounded-full hover:bg-primary transition"><i data-lucide="phone" class="w-5 h-5"></i></a>
            </div>
            <p class="text-xs opacity-50">&copy; 2025 Dapur Boski. All rights reserved.</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
    @yield('script')
</body>
</html>