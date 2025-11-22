@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Pengaturan Akun</h5>
            </div>
            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                    <a href="{{ route('page/account') }}" class="text-slate-400 dark:text-zink-200">Profil</a>
                </li>
                <li class="text-slate-700 dark:text-zink-100">Pengaturan</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
            <div class="xl:col-span-3">
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="rounded-full bg-slate-100 dark:bg-zink-600 shrink-0 ring-2 ring-white dark:ring-zink-700">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('assets/images/user/'.Auth::user()->avatar) }}" alt="" class="rounded-full size-14 object-cover">
                                @else
                                    <div class="flex items-center justify-center size-14 font-bold text-xl rounded-full bg-orange-100 text-orange-500">
                                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div class="grow">
                                <h6 class="mb-1 text-15">{{ Auth::user()->name }}</h6>
                                <p class="text-slate-500 dark:text-zink-200">Administrator</p>
                            </div>
                        </div>
                        
                        <div class="flex flex-col gap-1 text-sm font-medium text-slate-500 dark:text-zink-200 nav-tabs">
                            <a href="javascript:void(0);" data-tab-toggle data-target="personalTabs" class="group-[.active]:bg-orange-50 group-[.active]:text-orange-500 hover:text-orange-500 inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md active hover:bg-orange-50">
                                <i data-lucide="user" class="inline-block size-4 ltr:mr-2 rtl:ml-2"></i> Data Diri
                            </a>
                            <a href="javascript:void(0);" data-tab-toggle data-target="passwordTabs" class="group-[.active]:bg-orange-50 group-[.active]:text-orange-500 hover:text-orange-500 inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md hover:bg-orange-50">
                                <i data-lucide="lock" class="inline-block size-4 ltr:mr-2 rtl:ml-2"></i> Ganti Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-9">
                <div class="tab-content">
                    
                    <div class="block tab-pane" id="personalTabs">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15 text-orange-600 font-bold">Informasi Pribadi</h6>
                                <form action="#!" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="flex items-center gap-5 mb-5">
                                        <div class="relative rounded-full shadow-md size-24 bg-slate-100 profile-user">
                                            @if(Auth::user()->avatar)
                                                <img src="{{ asset('assets/images/user/'.Auth::user()->avatar) }}" alt="" class="rounded-full object-cover w-full h-full user-profile-image">
                                            @else
                                                <div class="flex items-center justify-center w-full h-full text-3xl font-bold text-slate-400">
                                                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                                </div>
                                            @endif
                                            <div class="absolute bottom-0 right-0 flex items-center justify-center rounded-full size-8 bg-slate-100 dark:bg-zink-600">
                                                <input id="profile-img-file-input" type="file" class="hidden profile-img-file-input">
                                                <label for="profile-img-file-input" class="flex items-center justify-center w-full h-full rounded-full cursor-pointer">
                                                    <i data-lucide="camera" class="size-4 text-slate-500 dark:text-zink-200"></i>
                                                </label>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 text-15">Foto Profil</h6>
                                            <p class="text-slate-500 dark:text-zink-200 text-sm">Format: JPG, PNG. Maksimal 2MB.</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                        <div class="md:col-span-1">
                                            <label class="inline-block mb-2 text-base font-medium">Nama Lengkap</label>
                                            <input type="text" class="form-input border-slate-200 focus:border-custom-500" value="{{ Auth::user()->name }}" placeholder="Nama Anda">
                                        </div>
                                        <div class="md:col-span-1">
                                            <label class="inline-block mb-2 text-base font-medium">Nomor Telepon</label>
                                            <input type="text" class="form-input border-slate-200 focus:border-custom-500" value="{{ Auth::user()->phone ?? '' }}" placeholder="0812...">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="inline-block mb-2 text-base font-medium">Email (Tidak dapat diubah)</label>
                                            <input type="email" class="form-input border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed" value="{{ Auth::user()->email }}" readonly>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="inline-block mb-2 text-base font-medium">Bio Singkat</label>
                                            <textarea class="form-input border-slate-200 focus:border-custom-500" rows="3" placeholder="Ceritakan sedikit tentang anda...">{{ Auth::user()->bio ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end gap-2 mt-5">
                                        <button type="button" class="text-slate-500 bg-white btn border-slate-200 hover:bg-slate-50">Batal</button>
                                        <button type="submit" class="text-white btn bg-orange-500 border-orange-500 hover:bg-orange-600">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="hidden tab-pane" id="passwordTabs">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15 text-orange-600 font-bold">Ganti Password</h6>
                                <form action="#!" method="POST">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                        <div class="md:col-span-2">
                                            <label class="inline-block mb-2 text-base font-medium">Password Lama</label>
                                            <input type="password" class="form-input border-slate-200 focus:border-custom-500" placeholder="Masukkan password lama">
                                        </div>
                                        <div class="md:col-span-1">
                                            <label class="inline-block mb-2 text-base font-medium">Password Baru</label>
                                            <input type="password" class="form-input border-slate-200 focus:border-custom-500" placeholder="Minimal 8 karakter">
                                        </div>
                                        <div class="md:col-span-1">
                                            <label class="inline-block mb-2 text-base font-medium">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-input border-slate-200 focus:border-custom-500" placeholder="Ulangi password baru">
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end gap-2 mt-5">
                                        <button type="button" class="text-slate-500 bg-white btn border-slate-200 hover:bg-slate-50">Batal</button>
                                        <button type="submit" class="text-white btn bg-green-500 border-green-500 hover:bg-green-600">Update Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
    <script src="{{ URL::to('assets/js/pages/pages-account-setting.init.js') }}"></script>
    <script>
        document.querySelectorAll('[data-tab-toggle]').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('[data-tab-toggle]').forEach(t => {
                    t.classList.remove('group-[.active]:bg-orange-50', 'group-[.active]:text-orange-500', 'active');
                });
                document.querySelectorAll('.tab-pane').forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('block');
                });
                this.classList.add('active', 'group-[.active]:bg-orange-50', 'group-[.active]:text-orange-500');
                const targetId = this.getAttribute('data-target');
                document.getElementById(targetId).classList.remove('hidden');
                document.getElementById(targetId).classList.add('block');
            });
        });
    </script>
@endsection