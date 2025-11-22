@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
        
        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Daftar Menu</h5>
            </div>
            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                    <a href="#!" class="text-slate-400 dark:text-zink-200">Manajemen Menu</a>
                </li>
                <li class="text-slate-700 dark:text-zink-100">
                    Daftar Menu
                </li>
            </ul>
        </div>

        <div class="card" id="productListTable">
            <div class="card-body">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 xl:grid-cols-12">
                    
                    <div class="xl:col-span-4">
                        <form action="{{ route('admin.menus.index') }}" method="GET">
                            <div class="relative">
                                <input type="text" name="q" value="{{ request('q') }}" 
                                    class="ltr:pl-8 rtl:pr-8 search form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500 w-full" 
                                    placeholder="Cari nama atau kode menu..." autocomplete="off">
                                <i data-lucide="search" class="inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500 dark:text-zink-200 fill-slate-100 dark:fill-zink-600"></i>
                            </div>
                        </form>
                    </div>

                    <div class="xl:col-span-3">
                        <select class="form-select border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500">
                            <option value="">Semua Kategori</option>
                            </select>
                    </div>

                    <div class="lg:col-span-2 ltr:lg:text-right rtl:lg:text-left xl:col-span-2 xl:col-start-11">
                        <a href="{{ route('admin.menus.create') }}" type="button" class="text-white btn bg-orange-500 border-orange-500 hover:text-white hover:bg-orange-600 hover:border-orange-600 focus:text-white focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 active:text-white active:bg-orange-600 active:border-orange-600 active:ring active:ring-orange-100 dark:ring-orange-400/20">
                            <i data-lucide="plus" class="inline-block size-4"></i> <span class="align-middle">Tambah Menu</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="!pt-1 card-body">
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap" id="productTable">
                        <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                            <tr>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 w-10">
                                    <div class="flex items-center h-full">
                                        <input id="productsCheckAll" class="size-4 cursor-pointer bg-white border border-slate-200 checked:bg-none dark:bg-zink-700 dark:border-zink-500 rounded-sm appearance-none arrow-none relative after:absolute after:content-['\eb7b'] after:top-0 after:left-0 after:font-remix after:leading-none after:opacity-0 checked:after:opacity-100 after:text-custom-500 checked:border-custom-500 dark:after:text-custom-500 dark:checked:border-custom-800" type="checkbox">
                                    </div>
                                </th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 sort product_code" data-sort="product_code">Kode</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 sort product_name" data-sort="product_name">Nama Menu</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 sort category" data-sort="category">Kategori</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 sort price" data-sort="price">Harga / Porsi</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 sort status" data-sort="status">Ketersediaan</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 action">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="list">
                            
                            {{-- LOOPING DATA MENU DARI DATABASE --}}
                            @forelse($menus as $menu)
                            <tr>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                    <div class="flex items-center h-full">
                                        <input class="size-4 cursor-pointer bg-white border border-slate-200 rounded-sm" type="checkbox">
                                    </div>
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                    <a href="#!" class="text-custom-500 hover:text-custom-600 font-bold">{{ $menu->code }}</a>
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 product_name">
                                    <div class="flex items-center gap-2">
                                        <div class="w-10 h-10 rounded bg-slate-100 flex items-center justify-center overflow-hidden">
                                            {{-- Tampilkan gambar jika ada, jika tidak, tampilkan default --}}
                                            @if($menu->image)
                                                <img src="{{ asset('storage/' . $menu->image) }}" alt="Foto Menu" class="h-full w-full object-cover">
                                            @else
                                                <img src="{{ asset('assets/images/img-01.png') }}" alt="Foto Menu" class="h-8">
                                            @endif
                                        </div>
                                        <h6 class="product_name text-slate-700 dark:text-zink-100">{{ $menu->name }}</h6>
                                    </div>
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 category">
                                    <span class="category px-2.5 py-0.5 text-xs inline-block font-medium rounded border bg-slate-100 border-slate-200 text-slate-500">{{ $menu->category }}</span>
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 price">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 status">
                                    @if($menu->status == 'Published')
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-green-100 text-green-500 border-transparent">Tersedia</span>
                                    @elseif($menu->status == 'Habis')
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-red-100 text-red-500 border-transparent">Habis</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-yellow-100 text-yellow-600 border-transparent">Draft</span>
                                    @endif
                                </td>
                                
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 action">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.menus.edit', $menu->id) }}" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-orange-100 text-orange-500 hover:text-white hover:bg-orange-500" title="Edit Menu">
                                            <i data-lucide="pencil" class="size-4"></i>
                                        </a>
                                        
                                        <button type="button" onclick="setDeleteAction('{{ route('admin.menus.destroy', $menu->id) }}')" data-modal-target="deleteModal" class="flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-red-100 text-red-500 hover:text-white hover:bg-red-500" title="Hapus Menu">
                                            <i data-lucide="trash-2" class="size-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-8">
                                    <div class="noresult">
                                        <div class="py-6 text-center">
                                            <i data-lucide="utensils" class="w-6 h-6 mx-auto mb-3 text-orange-500 fill-orange-100"></i>
                                            <h5 class="mt-2 mb-1">Menu Belum Ada</h5>
                                            <p class="mb-0 text-slate-500 dark:text-zink-200">Klik "Tambah Menu" di atas untuk memulai.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                    
                    {{-- TOMBOL PAGINASI --}}
                    <div class="flex flex-col items-center gap-4 px-4 mt-4 md:flex-row" id="pagination-element">
                        <div class="grow">
                            <p class="text-slate-500 dark:text-zink-200">
                                Menampilkan <b>{{ $menus->firstItem() ?? 0 }}</b> sampai <b>{{ $menus->lastItem() ?? 0 }}</b> dari <b>{{ $menus->total() }}</b> Menu
                            </p>
                        </div>

                        <div class="col-sm-auto mt-sm-0">
                            {{ $menus->links('pagination::tailwind') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<!-- DELETE MODAL -->
<div id="deleteModal" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
    <div class="w-screen md:w-[25rem] bg-white shadow rounded-md dark:bg-zink-600">
        <div class="max-h-[calc(theme('height.screen')_-_180px)] overflow-y-auto px-6 py-8">
            
            <div class="float-right">
                <button data-modal-close="deleteModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <div class="text-center mt-8">
                <div class="text-red-500 mb-4 flex justify-center">
                    <i data-lucide="trash-2" class="w-12 h-12"></i>
                </div>
                
                <h5 class="mb-1 text-lg font-bold">Hapus menu?</h5>
                <p class="text-slate-500 dark:text-zink-200">Tindakan ini tidak dapat dibatalkan.</p>
                
                <form id="deleteForm" method="POST" action="">
                    @csrf 
                    @method('DELETE')
                    
                    <div class="flex justify-center gap-2 mt-6">
                        <button type="button" data-modal-close="deleteModal" class="bg-white text-slate-500 btn border-slate-200 hover:bg-slate-50">
                            Batal
                        </button>
                        
                        <button type="submit" class="text-white bg-red-500 btn hover:bg-red-600">
                            Ya, Hapus
                        </button>
                    </div>
                </form>
                </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
function setDeleteAction(url) {
    const form = document.getElementById('deleteForm');
    form.action = url;

    // buka modal
    document.getElementById('deleteModal').classList.remove('hidden');
}
</script>


@endsection