@extends('layouts.master')

@section('content')
<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
            <div class="grow">
                <h5 class="text-16">Pengaturan Website</h5>
                <p class="text-slate-500">Atur tampilan dan informasi kontak Dapur Boski di sini.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
            
            <div class="xl:col-span-3">
                <div class="card">
                    <div class="card-body">
                        <div class="flex flex-col gap-1 text-sm font-medium text-slate-500 dark:text-zink-200 nav-tabs">
                            <a href="javascript:void(0);" data-tab-toggle data-target="identitas" class="group-[.active]:bg-orange-50 group-[.active]:text-orange-500 hover:text-orange-500 inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md active hover:bg-orange-50">
                                <i data-lucide="globe" class="inline-block size-4 ltr:mr-2 rtl:ml-2"></i> Identitas Web
                            </a>
                            <a href="javascript:void(0);" data-tab-toggle data-target="kontak" class="group-[.active]:bg-orange-50 group-[.active]:text-orange-500 hover:text-orange-500 inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md hover:bg-orange-50">
                                <i data-lucide="phone" class="inline-block size-4 ltr:mr-2 rtl:ml-2"></i> Kontak & WA
                            </a>
                            <a href="javascript:void(0);" data-tab-toggle data-target="tampilan" class="group-[.active]:bg-orange-50 group-[.active]:text-orange-500 hover:text-orange-500 inline-block px-4 py-2 text-base transition-all duration-300 ease-linear rounded-md hover:bg-orange-50">
                                <i data-lucide="image" class="inline-block size-4 ltr:mr-2 rtl:ml-2"></i> Banner & Tampilan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-9">
                <div class="tab-content">
                    
                    <div class="block tab-pane" id="identitas">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15 text-orange-600 font-bold">Informasi Dasar</h6>
                                <form action="#!">
                                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                                        <div class="md:col-span-2">
                                            <label class="inline-block mb-2 text-base font-medium">Nama Website / Bisnis</label>
                                            <input type="text" class="form-input border-slate-200 focus:border-custom-500" value="Dapur Boski">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="inline-block mb-2 text-base font-medium">Slogan / Tagline</label>
                                            <input type="text" class="form-input border-slate-200 focus:border-custom-500" value="Katering Praktis Rasa Fantastis">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="inline-block mb-2 text-base font-medium">Deskripsi Singkat (Tentang Kami)</label>
                                            <textarea class="form-input border-slate-200 focus:border-custom-500" rows="4">Dapur Boski adalah katering rumahan yang siap nemenin semua acara kamu. Kami menyediakan berbagai menu lezat, higienis, dan harga bersahabat.</textarea>
                                        </div>
                                    </div>
                                    <div class="flex justify-end mt-5">
                                        <button type="submit" class="text-white btn bg-orange-500 hover:bg-orange-600">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="hidden tab-pane" id="kontak">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15 text-orange-600 font-bold">Kontak Pemesanan (Penting)</h6>
                                <div class="bg-blue-50 p-3 rounded-md mb-4 text-sm text-blue-600">
                                    <i data-lucide="info" class="inline-block w-4 h-4 mr-1"></i> Nomor ini akan digunakan saat pelanggan klik tombol "Pesan Sekarang" di website.
                                </div>
                                <form action="#!">
                                    <div class="grid grid-cols-1 gap-5">
                                        <div>
                                            <label class="inline-block mb-2 text-base font-medium">Nomor WhatsApp Admin</label>
                                            <div class="flex">
                                                <div class="flex items-center justify-center px-3 border border-slate-200 bg-slate-50 rounded-l-md text-slate-500">+62</div>
                                                <input type="text" class="form-input border-slate-200 rounded-l-none focus:border-custom-500" value="812-3456-7890">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="inline-block mb-2 text-base font-medium">Email Bisnis</label>
                                            <input type="email" class="form-input border-slate-200 focus:border-custom-500" value="dapurboski@gmail.com">
                                        </div>
                                        <div>
                                            <label class="inline-block mb-2 text-base font-medium">Alamat Lengkap</label>
                                            <textarea class="form-input border-slate-200 focus:border-custom-500" rows="2">Jl. Sudimoro 5 No. 21, Mojolangu, Kec. Lowokwaru, Kota Malang</textarea>
                                        </div>
                                        <div>
                                            <label class="inline-block mb-2 text-base font-medium">Link Instagram</label>
                                            <input type="text" class="form-input border-slate-200 focus:border-custom-500" value="https://instagram.com/dapurboski">
                                        </div>
                                    </div>
                                    <div class="flex justify-end mt-5">
                                        <button type="submit" class="text-white btn bg-orange-500 hover:bg-orange-600">Simpan Kontak</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="hidden tab-pane" id="tampilan">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-4 text-15 text-orange-600 font-bold">Banner Halaman Depan</h6>
                                <form action="#!">
                                    <div class="grid grid-cols-1 gap-5">
                                        <div>
                                            <label class="inline-block mb-2 text-base font-medium">Logo Website</label>
                                            <div class="flex items-center gap-4">
                                                <div class="w-24 h-24 border rounded-md flex items-center justify-center bg-slate-100 p-2">
                                                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Saat Ini" class="h-full object-contain">
                                                </div>
                                                <input type="file" class="form-input border-slate-200">
                                            </div>
                                        </div>
                                        <div class="border-t border-dashed my-2"></div>
                                        <div>
                                            <label class="inline-block mb-2 text-base font-medium">Gambar Banner Utama (Hero)</label>
                                            <div class="w-full h-48 border rounded-md bg-slate-100 mb-2 overflow-hidden relative">
                                                <img src="{{ asset('assets/images/auth-bg.jpg') }}" class="w-full h-full object-cover opacity-70">
                                                <div class="absolute inset-0 flex items-center justify-center">
                                                    <span class="bg-black/50 text-white px-3 py-1 rounded text-sm">Preview Banner</span>
                                                </div>
                                            </div>
                                            <input type="file" class="form-input border-slate-200">
                                            <p class="text-xs text-slate-500 mt-1">Disarankan ukuran 1920x600 pixel.</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-end mt-5">
                                        <button type="submit" class="text-white btn bg-orange-500 hover:bg-orange-600">Update Tampilan</button>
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
    <script>
        // Simple Tab Logic if template doesn't handle it automatically
        document.querySelectorAll('[data-tab-toggle]').forEach(tab => {
            tab.addEventListener('click', function() {
                // 1. Remove active class from all tabs
                document.querySelectorAll('[data-tab-toggle]').forEach(t => {
                    t.classList.remove('group-[.active]:bg-orange-50', 'group-[.active]:text-orange-500', 'active');
                });
                // 2. Hide all content
                document.querySelectorAll('.tab-pane').forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('block');
                });
                
                // 3. Activate clicked tab
                this.classList.add('active', 'group-[.active]:bg-orange-50', 'group-[.active]:text-orange-500');
                
                // 4. Show target content
                const targetId = this.getAttribute('data-target');
                const targetContent = document.getElementById(targetId);
                if(targetContent) {
                    targetContent.classList.remove('hidden');
                    targetContent.classList.add('block');
                }
            });
        });
    </script>
@endsection