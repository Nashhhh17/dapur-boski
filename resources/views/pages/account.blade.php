@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Profil Saya</h5>
            </div>
            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                    <a href="#!" class="text-slate-400 dark:text-zink-200">Admin</a>
                </li>
                <li class="text-slate-700 dark:text-zink-100">Profil</li>
            </ul>
        </div>

        <div class="card p-0 overflow-hidden">
            <div class="h-32 bg-gradient-to-r from-orange-400 to-red-500 relative">
                <div class="absolute inset-0 bg-[url('../images/auth-bg.jpg')] opacity-20 bg-cover bg-center"></div>
            </div>
            
            <div class="card-body relative pt-0">
                <div class="flex flex-col md:flex-row gap-4 items-start">
                    <div class="-mt-12 relative">
                        <div class="size-24 rounded-full border-4 border-white dark:border-zink-700 bg-slate-100 flex items-center justify-center overflow-hidden shadow-lg">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('assets/images/user/'.Auth::user()->avatar) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <span class="text-3xl font-bold text-slate-400">
                                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                </span>
                            @endif
                        </div>
                        <div class="absolute bottom-1 right-1 size-4 bg-green-500 border-2 border-white dark:border-zink-700 rounded-full" title="Online"></div>
                    </div>

                    <div class="grow mt-2 md:mt-0">
                        <h5 class="text-xl font-bold">{{ Auth::user()->name ?? 'Nama Pengguna' }}</h5>
                        <p class="text-slate-500 dark:text-zink-200 flex items-center gap-1">
                            <i data-lucide="shield-check" class="size-4 text-orange-500"></i> Administrator Dapur Boski
                        </p>
                    </div>

                    <div class="mt-2 md:mt-0 shrink-0">
                        <a href="{{ route('page/account-settings') }}" class="px-4 py-2 text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 rounded-md transition-all shadow-md flex items-center gap-2">
                            <i data-lucide="settings" class="size-4"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-5">
            
            <div class="lg:col-span-1">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-4 text-15 font-bold text-slate-700 dark:text-white">Informasi Pribadi</h6>
                        
                        <div class="flex flex-col gap-4">
                            <div class="flex gap-3">
                                <div class="text-slate-400"><i data-lucide="mail" class="size-5"></i></div>
                                <div>
                                    <h6 class="text-sm font-medium mb-1">Email</h6>
                                    <p class="text-slate-500 dark:text-zink-200">{{ Auth::user()->email }}</p>
                                </div>
                            </div>
                            
                            <div class="flex gap-3">
                                <div class="text-slate-400"><i data-lucide="phone" class="size-5"></i></div>
                                <div>
                                    <h6 class="text-sm font-medium mb-1">No. Telepon</h6>
                                    <p class="text-slate-500 dark:text-zink-200">{{ Auth::user()->phone ?? '-' }}</p>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <div class="text-slate-400"><i data-lucide="calendar" class="size-5"></i></div>
                                <div>
                                    <h6 class="text-sm font-medium mb-1">Bergabung Sejak</h6>
                                    <p class="text-slate-500 dark:text-zink-200">{{ Auth::user()->created_at ? Auth::user()->created_at->format('d M Y') : '-' }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-4 text-15 font-bold text-slate-700 dark:text-white">Statistik Kinerja</h6>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                            <div class="p-4 rounded-md bg-slate-50 dark:bg-zink-600 border border-slate-200 dark:border-zink-500 text-center">
                                <h4 class="text-orange-500 font-bold text-2xl">152</h4>
                                <p class="text-slate-500 text-sm">Pesanan Diproses</p>
                            </div>
                            <div class="p-4 rounded-md bg-slate-50 dark:bg-zink-600 border border-slate-200 dark:border-zink-500 text-center">
                                <h4 class="text-green-500 font-bold text-2xl">4.9</h4>
                                <p class="text-slate-500 text-sm">Rating Layanan</p>
                            </div>
                            <div class="p-4 rounded-md bg-slate-50 dark:bg-zink-600 border border-slate-200 dark:border-zink-500 text-center">
                                <h4 class="text-blue-500 font-bold text-2xl">12</h4>
                                <p class="text-slate-500 text-sm">Bulan Aktif</p>
                            </div>
                        </div>

                        <h6 class="mb-3 text-15 font-bold text-slate-700 dark:text-white">Aktivitas Terakhir</h6>
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center gap-3 p-3 rounded-md border border-slate-100 dark:border-zink-500">
                                <div class="size-8 rounded-full bg-green-100 text-green-500 flex items-center justify-center shrink-0"><i data-lucide="check" class="size-4"></i></div>
                                <div>
                                    <p class="text-sm text-slate-600 dark:text-zink-200">Menyelesaikan pesanan <span class="font-bold">#ORD-1002</span> (Nasi Tumpeng)</p>
                                    <span class="text-xs text-slate-400">2 Jam yang lalu</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-md border border-slate-100 dark:border-zink-500">
                                <div class="size-8 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center shrink-0"><i data-lucide="edit" class="size-4"></i></div>
                                <div>
                                    <p class="text-sm text-slate-600 dark:text-zink-200">Mengubah harga menu <span class="font-bold">Sate Taichan</span></p>
                                    <span class="text-xs text-slate-400">Kemarin</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
        </div>

    </div>
</div>
@endsection