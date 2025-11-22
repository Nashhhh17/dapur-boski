@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
        
        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Kategori Menu</h5>
            </div>
            <div class="ltr:lg:text-right rtl:lg:text-left">
                <button type="button" data-modal-target="addCategoryModal" class="text-white btn bg-orange-500 border-orange-500 hover:text-white hover:bg-orange-600 hover:border-orange-600 focus:text-white focus:bg-orange-600 focus:border-orange-600 focus:ring focus:ring-orange-100 active:text-white active:bg-orange-600 active:border-orange-600 active:ring active:ring-orange-100 dark:ring-orange-400/20">
                    <i data-lucide="plus" class="inline-block size-4"></i> <span class="align-middle">Tambah Kategori</span>
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap">
                        <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                            <tr>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 w-10">#</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Nama Kategori</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Slug (URL)</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $index => $cat)
                            <tr>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">{{ $index + 1 }}</td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 font-bold text-slate-700">{{ $cat->name }}</td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 text-slate-500">{{ $cat->slug }}</td>
                                <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
                                    <div class="flex gap-2">
                                        <button type="button" onclick="editCategory({{ $cat->id }}, '{{ $cat->name }}')" data-modal-target="editCategoryModal" class="flex items-center justify-center size-8 transition-all duration-200 ease-linear rounded-md bg-slate-100 text-slate-500 hover:text-orange-500 hover:bg-orange-100">
                                            <i data-lucide="pencil" class="size-4"></i>
                                        </button>
                                        
                                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex items-center justify-center size-8 transition-all duration-200 ease-linear rounded-md bg-red-100 text-red-500 hover:bg-red-200">
                                                <i data-lucide="trash-2" class="size-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-slate-500">Belum ada kategori. Silakan tambah.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<div id="addCategoryModal" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
    <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b dark:border-zink-500">
            <h5 class="text-16 font-bold">Tambah Kategori</h5>
            <button data-modal-close="addCategoryModal" class="text-slate-400 hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
        </div>
        <div class="p-4">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="inline-block mb-2 text-base font-medium">Nama Kategori</label>
                    <input type="text" name="name" class="form-input border-slate-200 focus:border-custom-500 w-full" placeholder="Contoh: Makanan Tradisional" required>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" data-modal-close="addCategoryModal" class="bg-white text-slate-500 btn border-slate-200 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="text-white btn bg-orange-500 hover:bg-orange-600">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editCategoryModal" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
    <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600">
        <div class="flex items-center justify-between p-4 border-b dark:border-zink-500">
            <h5 class="text-16 font-bold">Edit Kategori</h5>
            <button data-modal-close="editCategoryModal" class="text-slate-400 hover:text-red-500"><i data-lucide="x" class="size-5"></i></button>
        </div>
        <div class="p-4">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="inline-block mb-2 text-base font-medium">Nama Kategori</label>
                    <input type="text" name="name" id="editName" class="form-input border-slate-200 focus:border-custom-500 w-full" required>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" data-modal-close="editCategoryModal" class="bg-white text-slate-500 btn border-slate-200 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="text-white btn bg-orange-500 hover:bg-orange-600">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    function editCategory(id, name) {
        // Set value input
        document.getElementById('editName').value = name;
        // Set action form url
        document.getElementById('editForm').action = "/admin/categories/" + id;
    }
</script>
@endsection