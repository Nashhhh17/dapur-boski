@extends('layouts.master')

@section('content')
    <div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
        <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">
            
            <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                <div class="grow">
                    <h5 class="text-16">Jadwal Katering</h5>
                </div>
                <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                    <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                        <a href="#!" class="text-slate-400 dark:text-zink-200">Operasional</a>
                    </li>
                    <li class="text-slate-700 dark:text-zink-100">
                        Kalender
                    </li>
                </ul>
            </div>

            <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
                <div class="xl:col-span-9">
                    <div class="card">
                        <div class="card-body">
                            <div cursor-pointerid='calendar-container'>
                                <button type="hidden" id="calendarBtn" data-modal-target="event-modal"></button>
                                <div id='calendar'></div>
                            </div>
                        </div>
                    </div>
                </div><div class="xl:col-span-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-4 text-15 font-bold text-orange-600">Pesanan Belum Terjadwal</h6>
                            <p class="text-xs text-slate-500 mb-3">Tarik pesanan ke kalender untuk menjadwalkan.</p>
                            
                            <div id='external-events' class="flex flex-col gap-3 mb-4">
                                <div data-class="bg-yellow-100 text-yellow-600 border-none rounded-md py-2 px-3 text-sm font-medium cursor-move" class='external-event fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event'>
                                    <i data-lucide="chef-hat" class="inline-block w-3 h-3 mr-1"></i> Masak 50 Box Ayam
                                </div>
                                <div data-class="bg-green-100 text-green-600 border-none rounded-md py-2 px-3 text-sm font-medium cursor-move" class='external-event fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event'>
                                    <i data-lucide="truck" class="inline-block w-3 h-3 mr-1"></i> Kirim Tumpeng (Bu Ani)
                                </div>
                                <div data-class="bg-purple-100 text-purple-600 border-none rounded-md py-2 px-3 text-sm font-medium cursor-move" class='external-event fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event'>
                                    <i data-lucide="utensils" class="inline-block w-3 h-3 mr-1"></i> Prasmanan Bank Jatim
                                </div>
                                <div data-class="bg-sky-100 text-sky-600 border-none rounded-md py-2 px-3 text-sm font-medium cursor-move" class='external-event fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event'>
                                    <i data-lucide="shopping-bag" class="inline-block w-3 h-3 mr-1"></i> Belanja Bahan Baku
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-200">
                                <h6 class="mb-3 text-15 font-bold">Legenda Warna</h6>
                                <ul class="flex flex-col gap-2 text-sm">
                                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-yellow-500"></span> Persiapan / Masak</li>
                                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500"></span> Pengiriman</li>
                                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-purple-500"></span> Acara Prasmanan</li>
                                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-sky-500"></span> Belanja / Lainnya</li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div></div>
            </div>
        </div>
    <div id="event-modal" modal-center="" class="fixed flex flex-col hidden transition-all duration-300 ease-in-out left-2/4 z-drawer -translate-x-2/4 -translate-y-2/4 ">
        <div class="w-screen md:w-[30rem] bg-white shadow rounded-md dark:bg-zink-600">
            <div class="flex items-center justify-between p-4 border-b dark:border-zink-500">
                <h5 class="text-16 font-bold" id="modal-title">Tambah Jadwal</h5>
                <button data-modal-close="event-modal" id="eventModal-close" class="transition-all duration-200 ease-linear text-slate-400 hover:text-red-500"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="max-h-[calc(theme('height.screen')_-_180px)] p-4 overflow-y-auto">
                <form class="needs-validation" name="event-form" id="form-event" autocomplete="off">
                    <div class="grid grid-cols-1 gap-4 xl:grid-cols-12">
                        <div class="xl:col-span-12">
                            <label for="event-title" class="inline-block mb-2 text-base font-medium">Nama Kegiatan</label>
                            <input type="text" id="event-title" class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" placeholder="Contoh: Masak 100 Porsi" required="">
                        </div>
                        <div class="xl:col-span-12">
                            <label for="event-category" class="inline-block mb-2 text-base font-medium">Kategori Kegiatan</label>
                            <select required="" class="form-select border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500" name="event-category" id="event-category">
                                <option>Pilih Kategori</option>
                                <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event text-yellow-500 w-[100%] !bg-yellow-100 border-none rounded-md py-1.5 px-3">Persiapan / Masak</option>
                                <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event text-green-500 w-[100%] !bg-green-100 border-none rounded-md py-1.5 px-3">Pengiriman</option>
                                <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event w-[100%] text-purple-500 !bg-purple-100 border-none rounded-md py-1.5 px-3">Prasmanan</option>
                                <option value="fc-event fc-h-event fc-daygrid-event fc-daygrid-block-event text-sky-500 w-[100%] !bg-sky-100 border-none rounded-md py-1.5 px-3">Belanja / Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" id="btn-delete-event" class="hidden text-white bg-red-500 btn hover:bg-red-600">Hapus</button>
                        <button type="button" data-modal-close="event-modal" class="text-slate-500 bg-white btn border-slate-200 hover:bg-slate-50">Batal</button>
                        <button type="submit" id="btn-save-event" class="text-white btn bg-orange-500 hover:bg-orange-600">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @section('script')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var containerEl = document.getElementById('external-events');
            
            // 1. Inisialisasi Fitur Drag & Drop (Untuk Pesanan Belum Terjadwal - Manual)
            var Draggable = FullCalendar.Draggable;
            new Draggable(containerEl, {
                itemSelector: '.external-event',
                eventData: function(eventEl) {
                    return {
                        title: eventEl.innerText.trim(),
                        classNames: eventEl.getAttribute('data-class')
                    };
                }
            });

            // 2. Inisialisasi Kalender Utama
            var calendar = new FullCalendar.Calendar(calendarEl, {
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                themeSystem: 'standard',
                initialView: 'dayGridMonth',
                editable: true,
                droppable: true, 
                selectable: true,
                
                // --- BAGIAN INI YANG BERUBAH (AMBIL DARI DATABASE) ---
                events: @json($events),
                // -----------------------------------------------------

                // Saat Event di-klik (Tampilkan Detail Singkat)
                eventClick: function(info) {
                    var props = info.event.extendedProps;
                    var status = props.status ? `Status: ${props.status}` : '';
                    var total = props.total ? `\nTotal: Rp ${props.total}` : '';
                    
                    alert('Detail Pesanan:\n' + info.event.title + '\n' + status + total);
                    
                    // Nanti bisa diarahkan ke halaman detail:
                    // window.location.href = '/app/ecommerce/order-overview'; 
                },

                dateClick: function(info) {
                    // Opsional: Buka modal tambah jadwal manual
                }
            });

            calendar.render();
        });
    </script>
@endsection