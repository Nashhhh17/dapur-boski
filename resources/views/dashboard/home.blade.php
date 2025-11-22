@extends('layouts.master')

@section('content')
    <!-- Page-content -->
    <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
        <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
            
            <!-- HEADER / BREADCRUMB -->
            <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                <div class="grow">
                    <h5 class="text-16">Dashboard</h5>
                </div>
                <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                    <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                        <a href="#!" class="text-slate-400 dark:text-zink-200">Dapur Boski</a>
                    </li>
                    <li class="text-slate-700 dark:text-zink-100">Statistik</li>
                </ul>
            </div>

            <div class="grid grid-cols-12 2xl:grid-cols-12 gap-x-5">
                
                {{-- WELCOME SECTION --}}
                <div class="col-span-12 md:order-1 xl:col-span-8 2xl:col-span-6">
                    <h5 class="mb-2 text-orange-600 font-bold">Halo, {{ auth()->user()->name }} 👋</h5>
                    <p class="mb-5 text-slate-500 dark:text-zink-200">
                        Pantau performa katering hari ini. Ada <a href="{{ route('app/ecommerce/orders') }}" class="underline text-slate-800 dark:text-zink-50 font-bold">{{ $pesananBaru ?? 0 }} Pesanan Baru</a> yang perlu dikonfirmasi segera. Semangat melayani pelanggan!
                    </p>
                </div>

                {{-- STATISTIK KECIL --}}
                <div class="col-span-12 md:order-2 xl:col-span-4 2xl:col-start-9 card">
                    <div class="p-4">
                        <div class="grid grid-cols-3">
                            <!-- Pesanan Baru -->
                            <div class="px-4 text-center ltr:border-r rtl:border-l border-slate-200 dark:border-zink-500 ltr:last:border-r-0 rtl:last:border-l-0">
                                <h6 class="mb-1 font-bold text-blue-500"><span class="counter-value" data-target="{{ $pesananBaru ?? 0 }}">0</span></h6>
                                <p class="text-slate-500 dark:text-zink-200 text-xs">Pesanan Baru</p>
                            </div>
                            <!-- Diproses -->
                            <div class="px-4 text-center ltr:border-r rtl:border-l border-slate-200 dark:border-zink-500 ltr:last:border-r-0 rtl:last:border-l-0">
                                <h6 class="mb-1 font-bold text-orange-500"><span class="counter-value" data-target="{{ $pesananDiproses ?? 0 }}">0</span></h6>
                                <p class="text-slate-500 dark:text-zink-200 text-xs">Diproses</p>
                            </div>
                            <!-- Selesai -->
                            <div class="px-4 text-center ltr:border-r rtl:border-l border-slate-200 dark:border-zink-500 ltr:last:border-r-0 rtl:last:border-l-0">
                                <h6 class="mb-1 font-bold text-green-500"><span class="counter-value" data-target="{{ $pesananSelesai ?? 0 }}">0</span></h6>
                                <p class="text-slate-500 dark:text-zink-200 text-xs">Selesai</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CHART 1: TOTAL PENDAPATAN --}}
                <div class="col-span-12 md:order-3 lg:col-span-6 2xl:col-span-3 card">
                    <div class="card-body">
                        <div class="grid grid-cols-12">
                            <div class="col-span-8 md:col-span-9">
                                <p class="text-slate-500 dark:text-slate-200">Total Pendapatan</p>
                                <h5 class="mt-3 mb-4">
                                    Rp <span id="totalPendapatan">{{ number_format($totalPendapatanBulanIni ?? 0, 0, ',', '.') }}</span>
                                </h5>
                            </div>
                            <div class="col-span-4 md:col-span-3">
                                <div id="totalEmployee" data-chart-colors='["bg-orange-500"]' dir="ltr" class="grow apex-charts"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <p class="text-slate-500 dark:text-slate-200 grow">
                                <span class="font-medium {{ ($persentasePendapatan ?? 0) >= 0 ? 'text-green-500' : 'text-red-500' }}">
                                    {{ ($persentasePendapatan ?? 0) >= 0 ? '+' : '' }}{{ number_format($persentasePendapatan ?? 0, 1) }}%
                                </span> 
                                {{ ($persentasePendapatan ?? 0) >= 0 ? 'Kenaikan' : 'Penurunan' }}
                            </p>
                            <p class="text-slate-500 dark:text-slate-200">Bulan Ini</p>
                        </div>
                    </div>
                </div>

                {{-- CHART 2: MENU TERJUAL --}}
                <div class="col-span-12 md:order-4 lg:col-span-6 2xl:col-span-3 card">
                    <div class="card-body">
                        <div class="grid grid-cols-12">
                            <div class="col-span-8 md:col-span-9">
                                <p class="text-slate-500 dark:text-slate-200">Menu Terjual</p>
                                <h5 class="mt-3 mb-4">
                                    <span id="totalMenuTerjual">{{ number_format($menuTerjualMingguIni ?? 0, 0, ',', '.') }}</span> Porsi
                                </h5>
                            </div>
                            <div class="col-span-4 md:col-span-3">
                                <div id="totalApplication" data-chart-colors='["bg-green-500"]' dir="ltr" class="grow apex-charts"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <p class="text-slate-500 dark:text-slate-200 grow">
                                <span class="font-medium {{ ($persentaseMenu ?? 0) >= 0 ? 'text-green-500' : 'text-red-500' }}">
                                    {{ ($persentaseMenu ?? 0) >= 0 ? '+' : '' }}{{ number_format($persentaseMenu ?? 0, 1) }}%
                                </span> 
                                {{ ($persentaseMenu ?? 0) >= 0 ? 'Kenaikan' : 'Penurunan' }}
                            </p>
                            <p class="text-slate-500 dark:text-slate-200">Minggu Ini</p>
                        </div>
                    </div>
                </div>

                {{-- CHART BESAR (GRAFIK BULANAN) --}}
                <div class="col-span-12 md:order-7 2xl:order-5 lg:col-span-12 2xl:col-span-6 2xl:row-span-2 card">
                    <div class="card-body">
                        <div class="flex items-center gap-2 mb-3">
                            <h6 class="mb-0 text-15 grow">Grafik Pesanan Bulanan</h6>
                        </div>
                        <div id="applicationReceivedChart" class="apex-charts" data-chart-colors='["bg-green-500", "bg-red-500"]' dir="ltr"></div>
                    </div>
                </div>

                {{-- TABEL PESANAN TERBARU --}}
                <div class="col-span-12 md:order-8 2xl:col-span-9 card">
                    <div class="card-body">
                        <div class="grid items-center grid-cols-1 gap-3 mb-5 xl:grid-cols-12">
                            <div class="xl:col-span-3">
                                <h6 class="text-15">Pesanan Terbaru</h6>
                            </div>
                            <div class="xl:col-span-4 xl:col-start-10">
                                <div class="flex gap-3">
                                    <div class="relative grow">
                                        <input type="text" id="searchOrder" class="ltr:pl-8 rtl:pr-8 search form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300 dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500 dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800 placeholder:text-slate-400 dark:placeholder:text-zink-200" placeholder="Cari pesanan..." autocomplete="off">
                                        <i data-lucide="search" class="inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="-mx-5 overflow-x-auto">
                            <table class="w-full whitespace-nowrap" id="orderTable">
                                <thead class="ltr:text-left rtl:text-right bg-slate-100 text-slate-500 dark:text-zink-200 dark:bg-zink-600">
                                    <tr>
                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold border-y border-slate-200 dark:border-zink-500">ID Pesanan</th>
                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold border-y border-slate-200 dark:border-zink-500">Nama Pemesan</th>
                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold border-y border-slate-200 dark:border-zink-500">Menu Utama</th>
                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold border-y border-slate-200 dark:border-zink-500">Total</th>
                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold border-y border-slate-200 dark:border-zink-500">Status</th>
                                        <th class="px-3.5 py-2.5 first:pl-5 last:pr-5 font-semibold border-y border-slate-200 dark:border-zink-500">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pesananTerbaru ?? [] as $order)
                                    <tr>
                                        <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                            <a href="{{ route('app/ecommerce/orders') }}" class="text-orange-600 font-bold">#{{ $order->order_code }}</a>
                                        </td>
                                        <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                            <div class="flex gap-2 items-center">
                                                @php
                                                    $colors = ['green', 'blue', 'purple', 'pink', 'yellow'];
                                                    $color = $colors[array_rand($colors)];
                                                @endphp
                                                <div class="bg-{{ $color }}-100 rounded-full size-8 flex items-center justify-center text-{{ $color }}-600 font-bold">
                                                    {{ strtoupper(substr($order->customer_name, 0, 1)) }}
                                                </div>
                                                <div class="grow">
                                                    <h6>{{ $order->customer_name }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                            {{ $order->orderItems->first()->menu_name ?? 'N/A' }}
                                            @if($order->orderItems->count() > 1)
                                                <span class="text-xs text-slate-500">+{{ $order->orderItems->count() - 1 }} lainnya</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                            @php
                                                $statusClass = match($order->order_status) {
                                                    'Completed' => 'bg-green-100 border-green-200 text-green-500',
                                                    'Processing', 'Confirmed' => 'bg-yellow-100 border-yellow-200 text-yellow-500',
                                                    'Pending' => 'bg-blue-100 border-blue-200 text-blue-500',
                                                    'Cancelled' => 'bg-red-100 border-red-200 text-red-500',
                                                    default => 'bg-slate-100 border-slate-200 text-slate-500'
                                                };
                                                $statusText = match($order->order_status) {
                                                    'Completed' => 'Selesai',
                                                    'Processing' => 'Diproses',
                                                    'Confirmed' => 'Dikonfirmasi',
                                                    'Pending' => 'Pending',
                                                    'Cancelled' => 'Dibatalkan',
                                                    default => $order->order_status
                                                };
                                            @endphp
                                            <span class="px-2.5 py-0.5 text-xs inline-block font-medium rounded border {{ $statusClass }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-2.5 first:pl-5 last:pr-5 border-y border-slate-200 dark:border-zink-500">
                                            <div class="flex gap-2">
                                                <a href="{{ route('app/ecommerce/orders') }}" class="flex items-center justify-center rounded-md size-8 bg-slate-100 text-slate-500 hover:text-orange-500 hover:bg-orange-100">
                                                    <i data-lucide="eye" class="size-4"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="px-3.5 py-8 text-center border-y border-slate-200 dark:border-zink-500">
                                            <div class="text-slate-500 dark:text-zink-200">
                                                <i data-lucide="inbox" class="inline-block size-12 mb-2"></i>
                                                <p>Belum ada pesanan</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- JADWAL PENGIRIMAN (SIDEBAR KANAN) --}}
                <div class="col-span-12 md:order-9 lg:col-span-6 lg:row-span-2 xl:col-span-4 xl:row-span-2 2xl:row-span-2 2xl:col-span-3 card">
                    <div class="card-body">
                        <h6 class="mb-3 text-15 grow">Jadwal Pengiriman</h6>
                        <div id="calendar" class="w-auto p-1"></div>
                        <div class="flex flex-col gap-4 mt-3">
                            @forelse($jadwalPengiriman ?? [] as $jadwal)
                            <div class="flex gap-3">
                                <div class="flex flex-col items-center justify-center border rounded-sm size-12 border-slate-200 dark:border-zink-500 shrink-0">
                                    <h6>{{ \Carbon\Carbon::parse($jadwal->event_date)->format('d') }}</h6> 
                                    <span class="text-sm text-slate-500 dark:text-zink-200">{{ \Carbon\Carbon::parse($jadwal->event_date)->format('M') }}</span>
                                </div>
                                <div class="grow">
                                    <h6 class="mb-1">
                                        {{ $jadwal->customer_name }} 
                                        <small class="inline-block px-2 font-medium border border-transparent rounded text-[11px] py-0.5 bg-slate-100 text-slate-500 dark:bg-slate-500/20 dark:text-zink-200 dark:border-transparent">
                                            {{ \Carbon\Carbon::parse($jadwal->event_time)->format('h:i A') }}
                                        </small>
                                    </h6>
                                    <p class="text-slate-500 dark:text-zink-200">
                                        {{ $jadwal->orderItems->sum('qty') }} Porsi - {{ $jadwal->service_type }}
                                    </p>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <i data-lucide="calendar-off" class="inline-block size-12 mb-2 text-slate-400"></i>
                                <p class="text-slate-500 dark:text-zink-200">Tidak ada jadwal pengiriman</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Page-content -->
@endsection

@section('script')
    <script src="{{ asset('assets/js/pages/dashboards-hr.init.js') }}"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data dari backend
            var grafikData = @json($grafikPesanan ?? []);
            
            // Inisialisasi ulang grafik dengan data dari database
            if (grafikData.length > 0) {
                // Destroy chart lama jika ada
                if (window.applicationReceivedChart) {
                    window.applicationReceivedChart.destroy();
                }
                
                // Ekstrak data
                var categories = grafikData.map(item => item.bulan);
                var completedData = grafikData.map(item => item.completed);
                var cancelledData = grafikData.map(item => item.cancelled);
                
                // Buat chart baru
                var options = {
                    series: [{
                        name: 'Pesanan Selesai',
                        data: completedData
                    }, {
                        name: 'Pesanan Dibatalkan',
                        data: cancelledData
                    }],
                    chart: {
                        height: 350,
                        type: 'area',
                        toolbar: {
                            show: false
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    colors: ['#10b981', '#ef4444'],
                    xaxis: {
                        categories: categories,
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        }
                    },
                    yaxis: {
                        labels: {
                            formatter: function (val) {
                                return Math.floor(val);
                            }
                        }
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right'
                    },
                    grid: {
                        borderColor: '#f1f1f1',
                        strokeDashArray: 3
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.4,
                            opacityTo: 0.1,
                            stops: [0, 90, 100]
                        }
                    }
                };
                
                window.applicationReceivedChart = new ApexCharts(
                    document.querySelector("#applicationReceivedChart"), 
                    options
                );
                window.applicationReceivedChart.render();
            }
            
            // Search functionality
            document.getElementById('searchOrder')?.addEventListener('keyup', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const rows = document.querySelectorAll('#orderTable tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        });
    </script>
@endsection