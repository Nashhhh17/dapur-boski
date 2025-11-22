@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
        
        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-xl font-bold text-slate-800 dark:text-white">Buat Pesanan Baru</h5>
            </div>
            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                    <a href="{{ route('app/ecommerce/orders') }}" class="text-slate-400 dark:text-zink-200 hover:text-custom-500">Daftar Pesanan</a>
                </li>
                <li class="text-slate-700 dark:text-zink-100 font-semibold">Buat Baru</li>
            </ul>
        </div>

        @if ($errors->any())
            <div class="mb-5 px-4 py-3 text-sm text-red-500 border border-red-200 rounded-md bg-red-50">
                <strong>Gagal Menyimpan!</strong>
                <ul class="mt-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                <div class="xl:col-span-8 flex flex-col gap-6">
                    
                    <div class="card">
                        <div class="card-header border-b border-slate-200 p-4 font-bold text-slate-800">
                            1. Informasi Pelanggan
                        </div>
                        <div class="card-body p-4">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div>
                                    <label class="inline-block mb-2 text-base font-medium">Nama Pemesan *</label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="form-input border-slate-200 w-full focus:border-custom-500" placeholder="Nama lengkap">
                                </div>
                                <div>
                                    <label class="inline-block mb-2 text-base font-medium">No. WhatsApp *</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required class="form-input border-slate-200 w-full focus:border-custom-500" placeholder="0812...">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="inline-block mb-2 text-base font-medium">Alamat Pengiriman</label>
                                    <textarea name="customer_address" class="form-input border-slate-200 w-full focus:border-custom-500" rows="2" placeholder="Alamat lengkap...">{{ old('customer_address') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header border-b border-slate-200 p-4 font-bold text-slate-800">
                            2. Detail Acara
                        </div>
                        <div class="card-body p-4">
                            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                                <div>
                                    <label class="inline-block mb-2 text-base font-medium">Tanggal Acara <span class="text-red-500">*</span></label>
<div class="relative">
    <input type="text" name="event_date" 
           class="form-input border-slate-200 focus:border-custom-500 w-full pl-9" 
           data-provider="flatpickr" 
           data-date-format="Y-m-d" 
           data-alt-input="true" 
           data-alt-format="d M, Y" 
           placeholder="Pilih Tanggal" required>
    <i data-lucide="calendar" class="absolute top-3 left-3 w-4 h-4 text-slate-400"></i>
</div>
                                </div>
                                <div>
                                    <label class="inline-block mb-2 text-base font-medium">Jam Makan *</label>
                                    <input type="time" name="event_time" class="form-input border-slate-200 w-full focus:border-custom-500" required>
                                </div>
                                <div>
                                    <label class="inline-block mb-2 text-base font-medium">Layanan</label>
                                    <select name="service_type" class="form-select border-slate-200 w-full focus:border-custom-500">
                                        <option value="Diantar">Diantar (Box/Besek)</option>
                                        <option value="Prasmanan">Prasmanan</option>
                                        <option value="Ambil Sendiri">Ambil Sendiri</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header border-b border-slate-200 p-4 font-bold text-slate-800">
                            3. Pilih Menu Makanan
                        </div>
                        <div class="card-body p-4">
                            <div id="itemsWrapper">
                                <div class="item-row grid grid-cols-12 gap-3 items-end mb-3 p-3 bg-slate-50 rounded border border-slate-200">
                                    <div class="col-span-12 md:col-span-5">
                                        <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Menu</label>
                                        <select name="items[0][name]" class="form-select border-slate-200 w-full menu-select" required onchange="updatePrice(this)">
                                            <option value="" data-price="0">-- Pilih Menu --</option>
                                            @foreach($menus as $menu)
                                                <option value="{{ $menu->name }}" data-price="{{ $menu->price }}">
                                                    {{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-6 md:col-span-2">
                                        <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Qty</label>
                                        <input type="number" name="items[0][qty]" class="form-input border-slate-200 w-full item-qty" value="1" min="1" required>
                                    </div>
                                    <div class="col-span-6 md:col-span-3">
                                        <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Harga (@)</label>
                                        <input type="number" name="items[0][price]" class="form-input border-slate-200 w-full item-price bg-slate-100" value="0" readonly>
                                    </div>
                                    <div class="col-span-12 md:col-span-2 flex gap-2">
                                        <button type="button" class="btn bg-green-500 text-white w-full h-[38px] flex items-center justify-center" id="addItemBtn"><i data-lucide="plus"></i></button>
                                        <button type="button" class="btn bg-red-500 text-white w-full h-[38px] flex items-center justify-center remove-item-btn hidden"><i data-lucide="trash-2"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h6 class="text-xs font-bold text-slate-500 uppercase mb-2">Ringkasan Pesanan</h6>
                                <div class="border rounded-md overflow-hidden border-slate-200">
                                    <table class="w-full text-sm text-left">
                                        <thead class="bg-slate-100 text-slate-500 font-semibold">
                                            <tr>
                                                <th class="px-4 py-2">Menu</th>
                                                <th class="px-4 py-2 text-center">Qty</th>
                                                <th class="px-4 py-2 text-right">Harga</th>
                                                <th class="px-4 py-2 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemsTableBody" class="divide-y divide-slate-200 bg-white">
                                            </tbody>
                                        <tfoot class="bg-orange-50 font-bold text-slate-800">
                                            <tr>
                                                <td colspan="3" class="px-4 py-3 text-right uppercase text-xs">Grand Total</td>
                                                <td class="px-4 py-3 text-right text-orange-600 text-base" id="subtotalText">Rp 0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-4">
                    <div class="card sticky top-[100px]">
                        <div class="card-header border-b border-slate-200 p-4 font-bold text-slate-800">
                            4. Pembayaran
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <label class="inline-block mb-2 text-base font-medium">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select border-slate-200 w-full">
                                    <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
                                    <option value="Tunai">Tunai (COD)</option>
                                    <option value="E-Wallet">E-Wallet (Dana/Ovo)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="inline-block mb-2 text-base font-medium">Status Pembayaran</label>
                                <select name="payment_status" class="form-select border-slate-200 w-full">
                                    <option value="Unpaid">Belum Bayar</option>
                                    <option value="DP">DP (Uang Muka)</option>
                                    <option value="Paid">Lunas</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="inline-block mb-2 text-base font-medium">Catatan (Internal)</label>
                                <textarea name="admin_note" class="form-input border-slate-200 w-full" rows="2"></textarea>
                            </div>

                            <input type="hidden" name="grand_total" id="grand_total_input" value="0">

                            <div class="grid grid-cols-2 gap-3 mt-6">
                                <a href="{{ route('app/ecommerce/orders') }}" class="w-full bg-white text-slate-500 btn border-slate-300 hover:bg-slate-50 text-center">Batal</a>
                                <button type="submit" class="w-full text-white btn bg-orange-500 hover:bg-orange-600 border-orange-500 shadow-md">Buat Pesanan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection

@section('script')
<script src="{{ URL::to('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
<script>
    // 1. AMBIL DATA MENU DARI CONTROLLER
    const menuList = @json($menus);
    
    document.addEventListener('DOMContentLoaded', function() {
        let itemsWrapper = document.getElementById('itemsWrapper');
        let itemsTableBody = document.getElementById('itemsTableBody');
        let addItemBtn = document.getElementById('addItemBtn');
        let itemIndex = 1; // Mulai dari index 1 karena 0 sudah ada

        const formatRupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

        // --- FUNGSI UPDATE HARGA ---
        window.updatePrice = function(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const price = selectedOption.getAttribute('data-price') || 0;
            const row = selectElement.closest('.item-row');
            
            // Isi input harga
            const priceInput = row.querySelector('.item-price');
            if(priceInput) priceInput.value = price;
            
            refreshTable();
        }

        // --- FUNGSI HITUNG TOTAL ---
        function refreshTable() {
            itemsTableBody.innerHTML = '';
            const rows = itemsWrapper.querySelectorAll('.item-row');
            let subtotal = 0;

            rows.forEach((row) => {
                const selectEl = row.querySelector('.menu-select');
                if(!selectEl) return;

                // Ambil teks menu yang dipilih
                const selectedText = selectEl.options[selectEl.selectedIndex]?.text || '-';
                // Bersihkan teks harga dari tampilan dropdown (misal: "Sate - Rp 30.000" -> "Sate")
                const name = selectedText.split(' - ')[0]; 

                const qty = parseInt(row.querySelector('.item-qty').value) || 0;
                const price = parseFloat(row.querySelector('.item-price').value) || 0;
                
                if(price > 0 && qty > 0) {
                    const lineTotal = qty * price;
                    subtotal += lineTotal;
                    
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="px-4 py-2 font-medium text-slate-700">${name}</td>
                        <td class="px-4 py-2 text-center text-slate-500">${qty}</td>
                        <td class="px-4 py-2 text-right text-slate-500">${formatRupiah(price)}</td>
                        <td class="px-4 py-2 text-right font-bold text-slate-700">${formatRupiah(lineTotal)}</td>
                    `;
                    itemsTableBody.appendChild(tr);
                }
            });

            document.getElementById('subtotalText').innerText = formatRupiah(subtotal);
            document.getElementById('grand_total_input').value = subtotal;
        }

        // --- FUNGSI TAMBAH BARIS BARU ---
        function addItemRow() {
            const newRow = document.createElement('div');
            newRow.className = 'item-row grid grid-cols-12 gap-3 items-end mb-3 p-3 bg-slate-50 rounded border border-slate-200';
            
            // Generate Opsi Menu
            let optionsHtml = '<option value="" data-price="0">-- Pilih Menu --</option>';
            if (menuList && menuList.length > 0) {
                menuList.forEach(menu => {
                    optionsHtml += `<option value="${menu.name}" data-price="${menu.price}">${menu.name} - ${formatRupiah(menu.price)}</option>`;
                });
            }

            newRow.innerHTML = `
                <div class="col-span-12 md:col-span-5">
                    <label class="text-xs font-bold text-slate-500 uppercase mb-1">Menu</label>
                    <select name="items[${itemIndex}][name]" class="form-select w-full menu-select" required onchange="updatePrice(this)">
                        ${optionsHtml}
                    </select>
                </div>
                <div class="col-span-6 md:col-span-2">
                    <label class="text-xs font-bold text-slate-500 uppercase mb-1">Qty</label>
                    <input type="number" name="items[${itemIndex}][qty]" class="form-input w-full item-qty" value="1" min="1" required>
                </div>
                <div class="col-span-6 md:col-span-3">
                    <label class="text-xs font-bold text-slate-500 uppercase mb-1">Harga (@)</label>
                    <input type="number" name="items[${itemIndex}][price]" class="form-input w-full item-price bg-slate-100" value="0" readonly>
                </div>
                <div class="col-span-12 md:col-span-2 flex gap-2">
                    <button type="button" class="btn bg-green-500 text-white w-full h-[38px] flex items-center justify-center add-sibling-btn">
                        <i data-lucide="plus" class="size-4"></i>
                    </button>
                    <button type="button" class="btn bg-red-500 text-white w-full h-[38px] flex items-center justify-center remove-item-btn">
                        <i data-lucide="trash-2" class="size-4"></i>
                    </button>
                </div>
            `;
            
            itemsWrapper.appendChild(newRow);
            itemIndex++;

            // Render ulang ikon
            if(typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // Pasang event listener untuk baris baru
            attachEvents(newRow);
        }

        function attachEvents(row) {
            // Event ganti qty -> update total
            const qtyInput = row.querySelector('.item-qty');
            if(qtyInput) {
                qtyInput.addEventListener('input', refreshTable);
            }

            // Event Hapus Baris
            const removeBtn = row.querySelector('.remove-item-btn');
            if(removeBtn) {
                removeBtn.addEventListener('click', function() {
                    row.remove();
                    refreshTable();
                });
            }

            // Event Tambah Baris (dari tombol plus di dalam baris)
            const addBtn = row.querySelector('.add-sibling-btn');
            if(addBtn) {
                addBtn.addEventListener('click', addItemRow);
            }
        }

        // --- INISIALISASI ---
        
        // Bind event ke baris pertama yang sudah ada di HTML
        const initialRow = itemsWrapper.querySelector('.item-row');
        if(initialRow) {
            attachEvents(initialRow);
        }
        
        // Bind event ke tombol Tambah utama (jika ada di luar loop)
        // Note: Di kode Anda, tombol tambah ada DI DALAM loop baris pertama.
        // Jadi attachEvents di atas sudah menanganinya.

        // Init Flatpickr
        if(typeof flatpickr !== 'undefined') {
            flatpickr("[data-provider='flatpickr']", { 
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d M, Y"
            });
        }
    });
</script>
@endsection