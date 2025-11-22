@extends('layouts.master')

@section('content')
    <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
        <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
            
            <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                <div class="grow">
                    <h5 class="text-16">Detail Pesanan</h5>
                </div>
                <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                    <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                        <a href="{{ route('app/ecommerce/orders') }}" class="text-slate-400 dark:text-zink-200">Daftar Pesanan</a>
                    </li>
                    <li class="text-slate-700 dark:text-zink-100">
                        Detail
                    </li>
                </ul>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-x-5">
                
                <div class="xl:col-span-9">
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                                <div class="lg:col-span-6">
                                    <h6 class="text-15 mb-1">Pesanan <span class="text-orange-600">#ORD-1001</span></h6>
                                    <p class="text-slate-500">Dibuat pada: 08 Juni 2025, 10:30 WIB</p>
                                </div>
                                <div class="lg:col-span-6 ltr:lg:text-right rtl:lg:text-left">
                                    <div class="flex gap-2 lg:justify-end">
                                        <a href="#!" class="text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20"><i data-lucide="printer" class="inline-block size-4 mr-1"></i> Cetak Invoice</a>
                                        <a href="#!" class="text-white btn bg-green-500 border-green-500 hover:text-white hover:bg-green-600 hover:border-green-600 focus:text-white focus:bg-green-600 focus:border-green-600 focus:ring focus:ring-green-100 active:text-white active:bg-green-600 active:border-green-600 active:ring active:ring-green-100 dark:ring-green-400/20"><i data-lucide="check-circle" class="inline-block size-4 mr-1"></i> Tandai Selesai</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-4 text-15">Lacak Status Pesanan</h6>
                            <div class="relative px-4 pb-4">
                                <div class="absolute left-4 top-9 w-[2px] h-full bg-slate-200 dark:bg-zink-500 lg:w-full lg:h-[2px] lg:left-0 lg:top-3"></div>
                                
                                <div class="flex flex-col gap-8 lg:flex-row lg:gap-0 lg:justify-between relative z-10">
                                    
                                    <div class="flex items-center lg:flex-col lg:text-center gap-4">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-500 text-white border-4 border-white dark:border-zink-700 shadow-md">
                                            <i data-lucide="check" class="size-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-15 font-bold">Pesanan Diterima</h6>
                                            <p class="text-slate-500 text-xs">08 Jun, 10:30 AM</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center lg:flex-col lg:text-center gap-4">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-500 text-white border-4 border-white dark:border-zink-700 shadow-md">
                                            <i data-lucide="chef-hat" class="size-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-15 font-bold">Sedang Dimasak</h6>
                                            <p class="text-slate-500 text-xs">14 Jun, 05:00 AM</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center lg:flex-col lg:text-center gap-4">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-orange-500 text-white border-4 border-white dark:border-zink-700 shadow-md animate-pulse">
                                            <i data-lucide="truck" class="size-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-15 font-bold text-orange-500">Dalam Pengiriman</h6>
                                            <p class="text-slate-500 text-xs">Hari ini, 09:00 AM</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center lg:flex-col lg:text-center gap-4">
                                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-slate-200 text-slate-500 border-4 border-white dark:border-zink-700">
                                            <i data-lucide="package-check" class="size-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-15 text-slate-400">Pesanan Selesai</h6>
                                            <p class="text-slate-400 text-xs">Estimasi: 10:00 AM</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-4 text-15">Rincian Menu</h6>
                            <div class="overflow-x-auto">
                                <table class="w-full whitespace-nowrap text-sm text-left">
                                    <thead class="bg-slate-100 text-slate-500">
                                        <tr>
                                            <th class="px-3.5 py-2.5 font-semibold">Nama Menu</th>
                                            <th class="px-3.5 py-2.5 font-semibold text-center">Harga</th>
                                            <th class="px-3.5 py-2.5 font-semibold text-center">Jumlah</th>
                                            <th class="px-3.5 py-2.5 font-semibold text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="px-3.5 py-2.5">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-12 h-12 rounded bg-slate-100 flex items-center justify-center">
                                                        <img src="{{ asset('assets/images/img-01.png') }}" class="h-10" alt="">
                                                    </div>
                                                    <div>
                                                        <h6 class="font-medium">Nasi Ayam Geprek</h6>
                                                        <p class="text-slate-500 text-xs">Catatan: Sambal pisah</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3.5 py-2.5 text-center">Rp 25.000</td>
                                            <td class="px-3.5 py-2.5 text-center">20</td>
                                            <td class="px-3.5 py-2.5 text-right font-bold">Rp 500.000</td>
                                        </tr>
                                        <tr>
                                            <td class="px-3.5 py-2.5">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-12 h-12 rounded bg-slate-100 flex items-center justify-center">
                                                        <img src="{{ asset('assets/images/img-02.png') }}" class="h-10" alt="">
                                                    </div>
                                                    <div>
                                                        <h6 class="font-medium">Sate Taichan</h6>
                                                        <p class="text-slate-500 text-xs">Catatan: Pedas banget</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3.5 py-2.5 text-center">Rp 30.000</td>
                                            <td class="px-3.5 py-2.5 text-center">10</td>
                                            <td class="px-3.5 py-2.5 text-right font-bold">Rp 300.000</td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="border-t border-slate-200">
                                        <tr>
                                            <td colspan="3" class="px-3.5 py-2.5 text-right font-medium">Subtotal</td>
                                            <td class="px-3.5 py-2.5 text-right font-bold">Rp 800.000</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="px-3.5 py-2.5 text-right font-medium text-green-500">Diskon (Promo)</td>
                                            <td class="px-3.5 py-2.5 text-right text-green-500">- Rp 50.000</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="px-3.5 py-2.5 text-right text-lg font-bold">Grand Total</td>
                                            <td class="px-3.5 py-2.5 text-right text-lg font-bold text-orange-600">Rp 750.000</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="xl:col-span-3">
                    
                    <div class="card">
                        <div class="card-header border-b border-slate-200 p-4">
                            <h6 class="text-15 font-bold">Informasi Pelanggan</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="flex items-center justify-center size-10 rounded-full bg-pink-100 text-pink-500 font-bold">
                                    IR
                                </div>
                                <div>
                                    <h6 class="text-15 font-medium">Ibu Ratna</h6>
                                    <p class="text-slate-500 text-sm">ratna@gmail.com</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-slate-500 mb-2">
                                <i data-lucide="phone" class="size-4"></i> 0812-3456-7890
                            </div>
                            <div class="flex items-center gap-2 text-slate-500">
                                <i data-lucide="map-pin" class="size-4"></i> Jl. Melati No. 45, Malang
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header border-b border-slate-200 p-4">
                            <h6 class="text-15 font-bold">Detail Acara</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <p class="text-slate-500 text-xs uppercase font-bold">Jadwal Pengiriman</p>
                                <h6 class="text-15 font-medium">15 Juni 2025</h6>
                                <p class="text-sm text-orange-600">Pukul 09:00 Pagi</p>
                            </div>
                            <div class="mb-3">
                                <p class="text-slate-500 text-xs uppercase font-bold">Layanan</p>
                                <h6 class="text-15 font-medium">Diantar (Box)</h6>
                            </div>
                            <div>
                                <p class="text-slate-500 text-xs uppercase font-bold">Kurir</p>
                                <h6 class="text-15 font-medium">Pak Slamet (Motor)</h6>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header border-b border-slate-200 p-4">
                            <h6 class="text-15 font-bold">Pembayaran</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-slate-100 rounded">
                                    <img src="{{ asset('assets/images/visa.png') }}" alt="" class="h-4"> </div>
                                <div>
                                    <h6 class="font-medium">Transfer BCA</h6>
                                    <p class="text-xs text-slate-500">Verified</p>
                                </div>
                            </div>
                            <p class="text-sm">Status: <span class="text-green-500 font-bold">Lunas</span></p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection