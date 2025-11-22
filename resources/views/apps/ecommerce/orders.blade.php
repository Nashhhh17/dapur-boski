@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
        
        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Daftar Pesanan</h5>
            </div>
            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                    <a href="#!" class="text-slate-400 dark:text-zink-200">Operasional</a>
                </li>
                <li class="text-slate-700 dark:text-zink-100">
                    Pesanan Masuk
                </li>
            </ul>
        </div>

        <div class="grid grid-cols-1 gap-x-5 md:grid-cols-2 2xl:grid-cols-12">
            
            {{-- PESANAN BARU (Pending) --}}
            <div class="2xl:col-span-3 2xl:row-span-1">
                <div class="card">
                    <div class="flex items-center gap-3 card-body">
                        <div class="flex items-center justify-center rounded-md size-12 text-15 bg-custom-50 text-custom-500 dark:bg-custom-500/20 shrink-0"><i data-lucide="shopping-bag"></i></div>
                        <div class="grow">
                            <h5 class="mb-1 text-16 font-bold counter-value" data-target="{{ $stats['total_pending'] ?? 0 }}">{{ $stats['total_pending'] ?? 0 }}</h5>
                            <p class="text-slate-500 dark:text-zink-200">Pesanan Baru (Pending)</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEDANG DIMASAK (Cooking) --}}
            <div class="2xl:col-span-3 2xl:row-span-1">
                <div class="card">
                    <div class="flex items-center gap-3 card-body">
                        <div class="flex items-center justify-center rounded-md size-12 text-15 bg-yellow-50 text-yellow-500 dark:bg-yellow-500/20 shrink-0"><i data-lucide="chef-hat"></i></div>
                        <div class="grow">
                            <h5 class="mb-1 text-16 font-bold counter-value" data-target="{{ $stats['total_cooking'] ?? 0 }}">{{ $stats['total_cooking'] ?? 0 }}</h5>
                            <p class="text-slate-500 dark:text-zink-200">Sedang Dimasak</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DALAM PENGIRIMAN (Delivery) --}}
            <div class="2xl:col-span-3 2xl:row-span-1">
                <div class="card">
                    <div class="flex items-center gap-3 card-body">
                        <div class="flex items-center justify-center text-green-500 rounded-md size-12 text-15 bg-green-50 dark:bg-green-500/20 shrink-0"><i data-lucide="truck"></i></div>
                        <div class="grow">
                            <h5 class="mb-1 text-16 font-bold counter-value" data-target="{{ $stats['total_delivery'] ?? 0 }}">{{ $stats['total_delivery'] ?? 0 }}</h5>
                            <p class="text-slate-500 dark:text-zink-200">Dalam Pengiriman</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PESANAN SELESAI (Completed) --}}
            <div class="2xl:col-span-3 2xl:row-span-1">
                <div class="card">
                    <div class="flex items-center gap-3 card-body">
                        <div class="flex items-center justify-center text-purple-500 rounded-md size-12 text-15 bg-purple-50 dark:bg-purple-500/20 shrink-0"><i data-lucide="check-circle"></i></div>
                        <div class="grow">
                            <h5 class="mb-1 text-16 font-bold counter-value" data-target="{{ $stats['total_completed'] ?? 0 }}">{{ $stats['total_completed'] ?? 0 }}</h5>
                            <p class="text-slate-500 dark:text-zink-200">Pesanan Selesai</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" id="ordersTable">
            <div class="card-body">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                    <div class="lg:col-span-3">
                        <div class="relative">
                            <input type="text" class="ltr:pl-8 rtl:pr-8 search form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 w-full" placeholder="Cari pesanan..." autocomplete="off">
                            <i data-lucide="search" class="inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200"></i>
                        </div>
                    </div>

                    <div class="lg:col-span-3">
                        <input type="text" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 w-full" data-provider="flatpickr" data-date-format="d M, Y" placeholder="Filter Tanggal Acara">
                    </div>

                    <div class="lg:col-span-2 lg:col-start-11">
                        <div class="ltr:lg:text-right rtl:lg:text-left">
                            <a href="{{ route('admin.orders.create') }}" class="text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20">
                                <i data-lucide="plus" class="inline-block size-4"></i> <span class="align-middle">Buat Pesanan Manual</span>
                            </a>
                        </div>
                    </div>
                </div>

                <ul class="flex flex-wrap w-full mt-5 text-sm font-medium text-center text-gray-500 nav-tabs">
                    <li class="group active">
                        <a href="javascript:void(0);" class="inline-block px-4 py-1.5 text-base transition-all duration-300 ease-linear rounded-md border border-transparent group-[.active]:bg-custom-500 group-[.active]:text-white hover:text-custom-500 active:text-custom-500 -mb-[1px]">Semua</a>
                    </li>
                    <li class="group">
                        <a href="javascript:void(0);" class="inline-block px-4 py-1.5 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 border border-transparent hover:text-custom-500 -mb-[1px]">Baru (Pending)</a>
                    </li>
                    <li class="group">
                        <a href="javascript:void(0);" class="inline-block px-4 py-1.5 text-base transition-all duration-300 ease-linear rounded-md text-slate-500 border border-transparent hover:text-custom-500 -mb-[1px]">Selesai</a>
                    </li>
                </ul>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full whitespace-nowrap">
                        <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                            <tr>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="order_id">ID Pesanan</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="order_date">Tgl Pesan</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="customer_name">Nama Pemesan</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="delivery_date">Tanggal Acara</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="payment_method">Layanan</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="amount">Total Harga</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200 sort" data-sort="delivery_status">Status</th>
                                <th class="px-3.5 py-2.5 font-semibold text-slate-500 border-b border-slate-200 dark:border-zink-500 dark:text-zink-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                    <a href="#!" class="text-custom-500 hover:text-custom-600 font-bold">{{ $order->order_code }}</a>
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $order->created_at->format('d M, H:i') }}</td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $order->customer_name }}</td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 text-orange-600 font-bold">
                                    {{ \Carbon\Carbon::parse($order->event_date)->format('d M Y') }}
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $order->service_type }}</td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                    @php
                                        $statusColor = match($order->order_status) {
                                            'Pending' => 'bg-yellow-100 text-yellow-600',
                                            'Cooking' => 'bg-blue-100 text-blue-600',
                                            'Delivery' => 'bg-purple-100 text-purple-600',
                                            'Completed' => 'bg-green-100 text-green-600',
                                            'Cancelled' => 'bg-red-100 text-red-600',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                        $statusLabel = match($order->order_status) {
                                            'Pending' => 'Baru Masuk',
                                            'Cooking' => 'Sedang Dimasak',
                                            'Delivery' => 'Dalam Pengiriman',
                                            'Completed' => 'Selesai',
                                            'Cancelled' => 'Dibatalkan',
                                            default => $order->order_status,
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 text-xs font-medium rounded border border-transparent {{ $statusColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td class="px-3.5 py-2.5 border-y dark:border-zink-500">
                                    <div class="flex gap-2">
                                        <button type="button" 
                                            data-modal-target="detailOrderModal"  
                                            onclick="openDetailModal({{ $order->id }})"
                                            class="flex items-center justify-center size-[30px] p-0 text-slate-500 btn bg-slate-100 hover:bg-blue-500 hover:text-white"
                                            title="Lihat Detail">
                                            <i data-lucide="eye" class="size-3"></i>
                                        </button>
                                    </div>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-slate-500">Belum ada pesanan masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ====================== MODAL DETAIL PESANAN ====================== -->
<div id="detailOrderModal" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
    <div class="w-screen md:w-[45rem] bg-white shadow rounded-md dark:bg-zink-600 max-h-[90vh] flex flex-col">
        
        <div class="flex items-center justify-between p-4 border-b dark:border-zink-500">
            <h5 class="text-16 font-bold text-slate-800 dark:text-white">Detail & Edit Pesanan</h5>
            <button onclick="closeDetailModal()" class="transition-all duration-200 ease-linear text-slate-400 hover:text-red-500">
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto" id="modalContent">
            <div class="flex flex-col items-center justify-center py-10">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-orange-500"></div>
                <p class="mt-2 text-slate-500">Memuat data...</p>
            </div>
        </div>

    </div>
</div>
<!-- ====================== END MODAL ====================== -->

<style>
/* === AESTHETIC MODAL === */
.custom-modal-dialog {
    max-width: 640px;
    margin: 40px auto;
}

.custom-modal-content {
    max-height: 85vh;
    overflow-y: auto;
    border-radius: 16px;
    border: none;
    box-shadow: 0px 8px 30px rgba(0,0,0,0.15);
}

.custom-modal-body {
    padding: 20px 28px;
}

.custom-modal-title {
    font-size: 20px;
    font-weight: 600;
}

/* Scrollbar */
.custom-modal-content::-webkit-scrollbar {
    width: 6px;
}
.custom-modal-content::-webkit-scrollbar-thumb {
    background: #c7c7c7;
    border-radius: 10px;
}
.custom-modal-content::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

</style>

@endsection
@section('script')
    <script>
    // --- 1. FUNGSI BUKA MODAL ---
    function openDetailModal(orderId) {
        // Tampilkan modal dengan menghapus class 'hidden'
        const modal = document.getElementById('detailOrderModal');
        modal.classList.remove('hidden');

        // Reset isi loading
        document.getElementById("modalContent").innerHTML = `
            <div class="flex flex-col items-center justify-center py-10">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-orange-500"></div>
                <p class="mt-2 text-slate-500">Memuat data...</p>
            </div>
        `;

        // Ambil Data
        fetch(`/admin/orders/${orderId}/detail`)
            .then(res => res.json())
            .then(data => {
                document.getElementById("modalContent").innerHTML = renderDetailContent(data);
                // Render ikon
                if (window.lucide) lucide.createIcons();
            })
            .catch(err => {
                document.getElementById("modalContent").innerHTML = `<p class="text-red-500 text-center">Gagal memuat data.</p>`;
            });
    }

    // --- 2. FUNGSI TUTUP MODAL ---
    function closeDetailModal() {
        const modal = document.getElementById('detailOrderModal');
        modal.classList.add('hidden');
    }

    // --- 3. RENDER KONTEN ---
    function renderDetailContent(order) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let itemsHTML = "";
        let grandTotal = 0;

        if (order.orderItems && order.orderItems.length > 0) {
            order.orderItems.forEach(item => {
                const lineTotal = item.qty * item.price;
                grandTotal += lineTotal;
                itemsHTML += `
                    <tr>
                        <td class="py-2 text-slate-600">${item.menu_name}</td>
                        <td class="py-2 text-center text-slate-600">${item.qty}</td>
                        <td class="py-2 text-right text-slate-600">Rp ${parseInt(item.price).toLocaleString('id-ID')}</td>
                        <td class="py-2 text-right font-bold text-slate-700">Rp ${lineTotal.toLocaleString('id-ID')}</td>
                    </tr>`;
            });
        } else {
            itemsHTML = `<tr><td colspan="4" class="text-center py-4 text-slate-400">Tidak ada menu</td></tr>`;
        }

        // Form Edit Lengkap (Versi Tailwind)
        return `
            <form action="/admin/orders/${order.id}/update-full" method="POST">
                <input type="hidden" name="_token" value="${csrfToken}">
                <input type="hidden" name="_method" value="PUT">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <div class="bg-slate-50 p-4 rounded border border-slate-200">
                        <h6 class="font-bold text-xs text-slate-500 uppercase mb-3 border-b pb-2">Pelanggan</h6>
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-slate-400 block mb-1">Nama</label>
                                <input type="text" name="customer_name" value="${order.customer_name}" class="form-input w-full text-sm py-1.5">
                            </div>
                            <div>
                                <label class="text-xs text-slate-400 block mb-1">WhatsApp</label>
                                <input type="text" name="whatsapp" value="${order.whatsapp ?? ''}" class="form-input w-full text-sm py-1.5">
                            </div>
                            <div>
                                <label class="text-xs text-slate-400 block mb-1">Alamat</label>
                                <textarea name="address" rows="2" class="form-input w-full text-sm py-1.5">${order.address ?? ''}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded border border-slate-200">
                        <h6 class="font-bold text-xs text-slate-500 uppercase mb-3 border-b pb-2">Acara & Status</h6>
                        <div class="space-y-3">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-xs text-slate-400 block mb-1">Tanggal</label>
                                    <input type="date" name="event_date" value="${order.event_date}" class="form-input w-full text-sm py-1.5">
                                </div>
                                <div>
                                    <label class="text-xs text-slate-400 block mb-1">Jam</label>
                                    <input type="time" name="event_time" value="${order.event_time}" class="form-input w-full text-sm py-1.5">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs text-slate-400 block mb-1">Status Pesanan</label>
                                <select name="order_status" class="form-select w-full text-sm py-1.5 font-bold text-orange-600 bg-orange-50 border-orange-200">
                                    <option value="Pending" ${order.order_status === 'Pending' ? 'selected' : ''}>⏳ Baru Masuk</option>
                                    <option value="Cooking" ${order.order_status === 'Cooking' ? 'selected' : ''}>🍳 Sedang Dimasak</option>
                                    <option value="Delivery" ${order.order_status === 'Delivery' ? 'selected' : ''}>🚚 Sedang Diantar</option>
                                    <option value="Completed" ${order.order_status === 'Completed' ? 'selected' : ''}>✅ Selesai</option>
                                    <option value="Cancelled" ${order.order_status === 'Cancelled' ? 'selected' : ''}>❌ Dibatalkan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="text-xs font-bold text-slate-500 mb-1 block">Metode Bayar</label>
                        <select name="payment_method" class="form-select w-full text-sm py-1.5">
                            <option value="Cash" ${order.payment_method === 'Cash' ? 'selected' : ''}>Cash</option>
                            <option value="Transfer Bank" ${order.payment_method === 'Transfer Bank' ? 'selected' : ''}>Transfer Bank</option>
                             <option value="E-Wallet" ${order.payment_method === 'E-Wallet' ? 'selected' : ''}>E-Wallet</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 mb-1 block">Status Bayar</label>
                        <select name="payment_status" class="form-select w-full text-sm py-1.5">
                            <option value="Unpaid" ${order.payment_status === 'Unpaid' ? 'selected' : ''} class="text-red-500">Belum Lunas</option>
                            <option value="DP" ${order.payment_status === 'DP' ? 'selected' : ''} class="text-yellow-600">DP</option>
                            <option value="Paid" ${order.payment_status === 'Paid' ? 'selected' : ''} class="text-green-600">Lunas</option>
                        </select>
                    </div>
                </div>

                <div class="border rounded border-slate-200 overflow-hidden mb-5">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-100 text-slate-500 text-xs font-bold uppercase">
                            <tr>
                                <th class="px-3 py-2">Menu</th>
                                <th class="px-3 py-2 text-center">Qty</th>
                                <th class="px-3 py-2 text-right">Harga</th>
                                <th class="px-3 py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            ${itemsHTML}
                        </tbody>
                        <tfoot class="bg-orange-50 font-bold text-slate-800">
                            <tr>
                                <td colspan="3" class="px-3 py-2 text-right border-t border-orange-100">Grand Total</td>
                                <td class="px-3 py-2 text-right text-orange-600 border-t border-orange-100">Rp ${grandTotal.toLocaleString('id-ID')}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeDetailModal()" class="btn bg-white border border-slate-300 text-slate-600 hover:bg-slate-50">Tutup</button>
                    <button type="submit" class="btn bg-orange-500 text-white hover:bg-orange-600 border-orange-500">Simpan Perubahan</button>
                </div>
            </form>
        `;
    }
</script>
@endsection