@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
        
        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Ulasan Pelanggan</h5>
            </div>
            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                    <a href="#!" class="text-slate-400 dark:text-zink-200">Operasional</a>
                </li>
                <li class="text-slate-700 dark:text-zink-100">Testimoni</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3 mb-5">
            <div class="card p-4 flex items-center gap-3 border-l-4 border-orange-500">
                <div class="p-2 bg-orange-100 text-orange-500 rounded-md"><i data-lucide="star" class="w-6 h-6"></i></div>
                <div>
                    <h6 class="text-lg font-bold">{{ $avgRating }} / 5.0</h6>
                    <p class="text-slate-500 text-sm">Rating Rata-rata</p>
                </div>
            </div>

            <div class="card p-4 flex items-center gap-3 border-l-4 border-green-500">
                <div class="p-2 bg-green-100 text-green-500 rounded-md"><i data-lucide="message-circle" class="w-6 h-6"></i></div>
                <div>
                    <h6 class="text-lg font-bold">{{ $total }}</h6>
                    <p class="text-slate-500 text-sm">Total Ulasan</p>
                </div>
            </div>

            <div class="card p-4 flex items-center gap-3 border-l-4 border-yellow-500">
                <div class="p-2 bg-yellow-100 text-yellow-600 rounded-md"><i data-lucide="loader" class="w-6 h-6"></i></div>
                <div>
                    <h6 class="text-lg font-bold">{{ $pending }} Baru</h6>
                    <p class="text-slate-500 text-sm">Perlu Moderasi</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 mb-5">
                    <div class="lg:col-span-4">
                        <div class="relative">
                            <input type="text" class="ltr:pl-8 rtl:pr-8 search form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Cari nama atau isi ulasan...">
                            <i data-lucide="search" class="inline-block size-4 absolute ltr:left-2.5 rtl:right-2.5 top-2.5 text-slate-500"></i>
                        </div>
                    </div>
                    <div class="lg:col-span-3">
                        <select class="form-select border-slate-200">
                            <option>Semua Rating</option>
                            <option>5 Bintang</option>
                            <option>4 Bintang</option>
                            <option>Di Bawah 3</option>
                        </select>
                    </div>
                    <div class="lg:col-span-3">
                        <select class="form-select border-slate-200">
                            <option>Semua Status</option>
                            <option>Published (Tampil)</option>
                            <option>Pending (Menunggu)</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap">
                        <thead class="ltr:text-left rtl:text-right bg-slate-100 dark:bg-zink-600">
                            <tr>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 w-10">
                                    <input class="size-4 cursor-pointer bg-white border border-slate-200 rounded-sm" type="checkbox">
                                </th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Pelanggan</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Rating</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500 w-1/3">Ulasan</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Tanggal</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Status</th>
                                <th class="px-3.5 py-2.5 font-semibold border-b border-slate-200 dark:border-zink-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
    @forelse($testimonials as $index => $item)
    <tr>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
            {{ $loop->iteration + ($testimonials->currentPage() - 1) * $testimonials->perPage() }}
        </td>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
            <div class="flex items-center gap-2">
                <div class="flex items-center justify-center size-8 rounded-full bg-slate-100 text-slate-500 font-bold text-xs">
                    {{ substr($item->name, 0, 2) }}
                </div>
                <div>
                    <h6 class="mb-0 text-sm">{{ $item->name }}</h6>
                    <p class="text-xs text-slate-500">{{ $item->email }}</p>
                </div>
            </div>
        </td>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
            <div class="flex text-yellow-500">
                {{-- Looping Bintang --}}
                @for($i = 1; $i <= 5; $i++)
                    <i data-lucide="star" class="size-4 {{ $i <= $item->rating ? 'fill-yellow-500' : 'text-slate-300' }}"></i>
                @endfor
            </div>
        </td>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 whitespace-normal max-w-xs">
            <p class="text-sm text-slate-600 italic">"{{ $item->comment }}"</p>
        </td>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500 text-sm">
            {{ $item->created_at->format('d M Y') }}
        </td>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
            @if($item->status == 'Published')
                <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-green-100 text-green-500 border-transparent">Tampil</span>
            @elseif($item->status == 'Pending')
                <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-yellow-100 text-yellow-600 border-transparent">Menunggu</span>
            @else
                <span class="px-2.5 py-0.5 text-xs font-medium rounded border bg-slate-100 text-slate-500 border-transparent">Disembunyikan</span>
            @endif
        </td>
        <td class="px-3.5 py-2.5 border-y border-slate-200 dark:border-zink-500">
            <div class="flex gap-2">
                
                @if($item->status != 'Published')
                <form action="{{ route('testimonials.updateStatus', $item->id) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="Published">
                    <button type="submit" class="size-8 flex items-center justify-center bg-green-100 hover:bg-green-200 rounded text-green-500" title="Tampilkan di Web">
                        <i data-lucide="check" class="size-4"></i>
                    </button>
                </form>
                @else
                <form action="{{ route('testimonials.updateStatus', $item->id) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="Hidden">
                    <button type="submit" class="size-8 flex items-center justify-center bg-slate-100 hover:bg-slate-200 rounded text-slate-500" title="Sembunyikan">
                        <i data-lucide="eye-off" class="size-4"></i>
                    </button>
                </form>
                @endif

                <button type="button" onclick="setDeleteAction('{{ route('testimonials.destroy', $item->id) }}')" data-modal-target="deleteModal" class="size-8 flex items-center justify-center bg-red-100 hover:bg-red-200 rounded text-red-500">
                    <i data-lucide="trash-2" class="size-4"></i>
                </button>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-center py-5 text-slate-500">Belum ada ulasan masuk.</td>
    </tr>
    @endforelse
</tbody>
                    </table>
                </div>
                
                <div class="flex flex-col items-center mt-5 md:flex-row">
                    <div class="mb-4 grow md:mb-0">
                        <p class="text-slate-500 dark:text-zink-200">Menampilkan <b>2</b> dari <b>128</b> Ulasan</p>
                    </div>
                    <ul class="flex flex-wrap items-center gap-2 shrink-0">
                        <li><a href="#!" class="inline-flex items-center justify-center bg-white h-8 px-3 border rounded border-slate-200 text-slate-500 hover:text-custom-500">Prev</a></li>
                        <li><a href="#!" class="inline-flex items-center justify-center bg-custom-500 h-8 px-3 border border-custom-500 text-white">1</a></li>
                        <li><a href="#!" class="inline-flex items-center justify-center bg-white h-8 px-3 border rounded border-slate-200 text-slate-500 hover:text-custom-500">Next</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>

<div id="deleteModal" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 show">
    <div class="w-screen md:w-[25rem] bg-white shadow rounded-md dark:bg-zink-600">
        <div class="max-h-[calc(theme('height.screen')_-_180px)] overflow-y-auto px-6 py-8">
            <div class="float-right">
                <button data-modal-close="deleteModal" class="transition-all duration-200 ease-linear text-slate-500 hover:text-red-500"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="text-center mt-8">
                <div class="text-red-500 mb-4 flex justify-center">
                    <i data-lucide="trash-2" class="w-12 h-12"></i>
                </div>
                <h5 class="mb-1 text-lg font-bold">Hapus Ulasan?</h5>
                <p class="text-slate-500 dark:text-zink-200">Tindakan ini tidak dapat dibatalkan.</p>
                <div class="flex justify-center gap-2 mt-6">
                    <button type="button" data-modal-close="deleteModal" class="bg-white text-slate-500 btn border-slate-200 hover:bg-slate-50">Batal</button>
                    <button type="button" class="text-white bg-red-500 btn hover:bg-red-600">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>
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
                
                <h5 class="mb-1 text-lg font-bold">Hapus Ulasan?</h5>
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
        var form = document.getElementById('deleteForm');
        if(form) form.action = url;
    }
</script>
@endsection