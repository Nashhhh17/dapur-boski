@extends('layouts.master')

@section('content')
    <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
        <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

            <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                <div class="grow">
                    <h5 class="text-16">{{ isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru' }}</h5>
                </div>
                <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                    <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                        <a href="{{ route('admin.menus.index') }}" class="text-slate-400 dark:text-zink-200 hover:text-custom-500">Daftar Menu</a>
                    </li>
                    <li class="text-slate-700 dark:text-zink-100">{{ isset($menu) ? 'Edit' : 'Tambah Baru' }}</li>
                </ul>
            </div>
            
            <form 
                action="{{ isset($menu) ? route('admin.menus.update', $menu->id) : route('admin.menus.store') }}" 
                method="POST" 
                enctype="multipart/form-data" 
                class="xl:col-span-9"
            >
                @csrf
                {{-- Method PUT untuk Update --}}
                @if(isset($menu))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 xl:grid-cols-12 gap-x-5">
                    
                    <div class="xl:col-span-9">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15 text-orange-600 font-bold">Informasi Menu</h6>
                                
                                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 xl:grid-cols-12">
                                    <div class="xl:col-span-6">
                                        <label for="productNameInput" class="inline-block mb-2 text-base font-medium">Nama Menu</label>
                                        <input type="text" name="name" id="productNameInput" class="form-input border-slate-200 focus:border-custom-500 w-full" placeholder="Contoh: Nasi Ayam Geprek" value="{{ $menu->name ?? old('name') }}" required>
                                        <p class="mt-1 text-sm text-slate-400 dark:text-zink-200">Gunakan nama yang menarik dan jelas.</p>
                                    </div>

                                    <div class="xl:col-span-6">
                                        <label for="productCodeInput" class="inline-block mb-2 text-base font-medium">Kode Menu</label>
                                        <input type="text" name="code" id="productCodeInput" class="form-input border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed w-full" placeholder="Kode Menu" value="{{ $menu->code ?? $newCode }}" readonly>
                                        <p class="mt-1 text-sm text-slate-400 dark:text-zink-200">Kode dibuat otomatis oleh sistem.</p>
                                    </div>

                                    <div class="xl:col-span-4">
                                        <label for="categorySelect" class="inline-block mb-2 text-base font-medium">Kategori</label>
                                        <select name="category" class="form-select border-slate-200 focus:border-custom-500 w-full cursor-pointer" required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->name }}" 
                                                    {{ (isset($menu) && $menu->category == $category->name) ? 'selected' : (old('category') == $category->name ? 'selected' : '') }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="xl:col-span-4">
                                        <label for="productPrice" class="inline-block mb-2 text-base font-medium">Harga (Rp)</label>
                                        <input type="number" name="price" id="productPrice" class="form-input border-slate-200 focus:border-custom-500 w-full" placeholder="0" value="{{ $menu->price ?? old('price') }}" required>
                                    </div>

                                    <div class="xl:col-span-4">
                                        <label for="productStatus" class="inline-block mb-2 text-base font-medium">Status Ketersediaan</label>
                                        <select name="status" id="productStatus" class="form-select border-slate-200 focus:border-custom-500 w-full cursor-pointer">
                                            <option value="Published" {{ (isset($menu) && $menu->status == 'Published') ? 'selected' : '' }}>Tersedia</option>
                                            <option value="Habis" {{ (isset($menu) && $menu->status == 'Habis') ? 'selected' : '' }}>Habis / Kosong</option>
                                            <option value="Draft" {{ (isset($menu) && $menu->status == 'Draft') ? 'selected' : '' }}>Draft</option>
                                        </select>
                                    </div>

                                    <div class="lg:col-span-2 xl:col-span-12">
                                        <div>
                                            <label for="productDescription" class="inline-block mb-2 text-base font-medium">Deskripsi Menu</label>
                                            <textarea name="description" class="form-input border-slate-200 focus:border-custom-500 w-full" id="productDescription" placeholder="Jelaskan komposisi dan rasa makanan..." rows="4">{{ $menu->description ?? old('description') }}</textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="lg:col-span-2 xl:col-span-6">
                                        <label class="inline-block mb-2 text-base font-medium">Foto Menu</label>
                                        <input type="file" name="image" class="form-input border-slate-200 focus:border-custom-500 w-full file:bg-orange-50 file:text-orange-700">
                                        @if(isset($menu) && $menu->image)
                                            <p class="text-xs text-slate-500 mt-1">Foto saat ini:</p>
                                            <img src="{{ asset('storage/' . $menu->image) }}" alt="Foto Menu Saat Ini" class="w-16 h-16 object-cover rounded mt-1">
                                        @endif
                                    </div>
                                    
                                    <div class="lg:col-span-2 xl:col-span-6">
                                        <label class="inline-block mb-2 text-base font-medium">File Nilai Gizi (PDF/Gambar)</label>
                                        <input type="file" name="nutrition_file" class="form-input border-slate-200 focus:border-custom-500 w-full file:bg-orange-50 file:text-orange-700">
                                        @if(isset($menu) && $menu->nutrition_file)
                                            <p class="text-xs text-slate-500 mt-1">File Gizi saat ini: 
                                                <a href="{{ asset('storage/' . $menu->nutrition_file) }}" target="_blank" class="text-blue-500 underline">Lihat File</a>
                                            </p>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="xl:col-span-3">
                        <div class="card sticky top-[calc(theme('spacing.header')_*_1.3)]">
                            <div class="card-body">
                                <h6 class="mb-4 text-15">Preview Tampilan</h6>

                                <div class="px-5 py-8 rounded-md bg-slate-50 dark:bg-zink-600 flex justify-center">
                                    <img src="{{ asset('assets/images/img-01.png') }}" alt="" class="h-44 object-contain">
                                </div>

                                <div class="mt-3">
                                    <h5 class="mb-2 text-orange-600">Rp {{ number_format($menu->price ?? 25000, 0, ',', '.') }}</h5>
                                    <h6 class="mb-1 text-15 font-bold">{{ $menu->name ?? 'Nasi Ayam Geprek' }}</h6>
                                    <p class="text-slate-500 dark:text-zink-200 text-sm">{{ $menu->category ?? 'Makanan Modern' }}</p>
                                </div>
                                
                                <div class="flex justify-end gap-2 mt-4 pt-4 border-t border-slate-200 dark:border-zink-500">
                                    <button type="submit" class="w-full text-white btn bg-orange-500 border-orange-500 hover:bg-orange-600">
                                        {{ isset($menu) ? 'Simpan Perubahan' : 'Simpan Menu' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
            
        </div>
    </div>
@endsection