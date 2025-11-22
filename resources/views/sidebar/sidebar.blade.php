<div>
    <div class="mb-4 px-6 pt-4 group-data-[sidebar-size=sm]:hidden">
        <h3 class="text-xl font-bold text-orange-600">Admin Panel</h3>
    </div>

    <ul class="group-data-[layout=horizontal]:flex group-data-[layout=horizontal]:flex-col group-data-[layout=horizontal]:md:flex-row" id="navbar-nav">
        
        <li class="px-4 py-1 text-vertical-menu-item uppercase font-medium text-[11px] cursor-default tracking-wider mt-2 group-data-[sidebar-size=sm]:hidden">
            <span data-key="t-menu">Utama</span>
        </li>

        <li class="relative">
            <a href="{{ route('home') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 {{ request()->routeIs('home') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}">
                <i data-lucide="monitor" class="w-4 h-4 mr-3"></i> 
                <span class="group-data-[sidebar-size=sm]:hidden">Dashboard</span>
            </a>
        </li>

        <li class="px-4 py-1 text-vertical-menu-item uppercase font-medium text-[11px] cursor-default tracking-wider mt-4 group-data-[sidebar-size=sm]:hidden">
            <span data-key="t-apps">Operasional</span>
        </li>

        <li class="relative">
            <a href="{{ route('categories.index') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 {{ request()->routeIs('categories*') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}" title="Kategori">
                <i data-lucide="layers" class="w-4 h-4 mr-3 group-data-[sidebar-size=sm]:mr-0"></i>
                <span class="group-data-[sidebar-size=sm]:hidden">Kategori</span>
            </a>
        </li>

        <li class="relative">
            <a href="{{ route('app/ecommerce/products/list') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 {{ request()->routeIs('app/ecommerce/products*') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}">
                <i data-lucide="utensils" class="w-4 h-4 mr-3"></i>
                <span class="group-data-[sidebar-size=sm]:hidden">Data Menu</span>
            </a>
        </li>

        <li class="relative">
            <a href="{{ route('app/ecommerce/orders') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 
               group-data-[sidebar-size=sm]:justify-center group-data-[sidebar-size=sm]:px-2 
               {{ request()->routeIs('app/ecommerce/orders*') || request()->routeIs('orders.create') || request()->routeIs('admin.orders.create') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}" title="Pesanan Masuk">
                
                <i data-lucide="shopping-bag" class="w-4 h-4 mr-3 group-data-[sidebar-size=sm]:mr-0"></i>
                <span class="group-data-[sidebar-size=sm]:hidden">Pesanan Masuk</span>
                
                <span class="ml-auto bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full group-data-[sidebar-size=sm]:hidden">Baru</span>
                <span class="hidden group-data-[sidebar-size=sm]:block absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
            </a>
        </li>

       <li class="relative">
            <a href="{{ route('testimonials.index') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 
               group-data-[sidebar-size=sm]:justify-center group-data-[sidebar-size=sm]:px-2 
               {{ request()->routeIs('testimonials*') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}" title="Testimoni / Ulasan">
                
                <i data-lucide="star" class="w-4 h-4 mr-3 group-data-[sidebar-size=sm]:mr-0"></i>
                <span class="group-data-[sidebar-size=sm]:hidden">Testimoni / Ulasan</span>
            </a>
        </li>

        <li class="px-4 py-1 text-vertical-menu-item uppercase font-medium text-[11px] cursor-default tracking-wider mt-4 group-data-[sidebar-size=sm]:hidden">
            <span data-key="t-pages">Lainnya</span>
        </li>

        <li class="relative">
            <a href="{{ route('app/calendar') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 {{ request()->routeIs('app/calendar') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}">
                <i data-lucide="calendar-days" class="w-4 h-4 mr-3"></i>
                <span class="group-data-[sidebar-size=sm]:hidden">Kalender</span>
            </a>
        </li>

        <li class="relative">
            <a href="{{ route('admin.website.settings') }}" 
               class="flex items-center px-6 py-2.5 text-vertical-menu-item hover:bg-orange-50 hover:text-orange-600 transition-all rounded-md mx-3 my-1 {{ request()->routeIs('admin.website.settings') ? 'bg-orange-100 text-orange-600 font-bold' : '' }}" title="Pengaturan Web">
                <i data-lucide="settings" class="w-4 h-4 mr-3 group-data-[sidebar-size=sm]:mr-0"></i>
                <span class="group-data-[sidebar-size=sm]:hidden">Pengaturan Web</span>
            </a>
        </li>

        <li class="relative mt-4">
             <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-6 py-2.5 text-red-500 hover:bg-red-50 transition-all rounded-md mx-3 my-1" title="Logout">
                    <i data-lucide="log-out" class="w-4 h-4 mr-3"></i>
                    <span class="group-data-[sidebar-size=sm]:hidden">Keluar (Logout)</span>
                </button>
            </form>
        </li>

    </ul>
</div>