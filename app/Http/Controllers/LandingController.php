<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Testimonial;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil data Menu yang statusnya 'Published'
        $menus = Menu::where('status', 'Published')->latest()->get();

        // Ambil Testimoni yang statusnya 'Published'
        $testimonials = Testimonial::where('status', 'Published')->latest()->take(6)->get();
// Folder 'pengguna', file 'home'
return view('pengguna.home', compact('menus', 'testimonials'));
    }

    // Fungsi untuk Simpan Pesanan dari Halaman Depan
    public function storePublicOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'whatsapp' => 'required',
            'event_date' => 'required',
            'menu_id' => 'required'
        ]);

        // Simpan ke Database (Biar masuk Admin Panel)
        $order = Order::create([
            'order_code' => 'ORD-' . strtoupper(Str::random(6)),
            'customer_name' => $request->customer_name,
            'whatsapp' => $request->whatsapp,
            'event_date' => $request->event_date,
            'event_time' => '00:00:00', // Default dulu
            'service_type' => 'Diantar', // Default
            'payment_method' => 'Transfer',
            'payment_status' => 'Unpaid',
            'order_status' => 'Pending',
            'total_price' => 0, // Nanti admin yang update harga fix-nya
            'notes' => 'Pesanan dari Website: ' . $request->menu_name . ' (' . $request->qty . ' porsi)'
        ]);

        // Redirect ke WhatsApp
        $message = "Halo Admin Dapur Boski, saya sudah pesan di web.%0a%0aKode: *$order->order_code*%0aNama: $request->customer_name%0aMenu: $request->menu_name%0aJumlah: $request->qty%0aTanggal: $request->event_date%0a%0aMohon diproses ya!";
        
        return redirect("https://wa.me/6281234567890?text=$message");
    }

    public function menu()
    {
        // Ambil semua nama kategori dari tabel Category
        $categories = Category::pluck('name')->toArray();

        // Menu yang dikelompokkan per kategori
        $menus_by_category = [];
        foreach ($categories as $cat) {
            $menus_by_category[$cat] = Menu::where('category', $cat)
                ->where('status', 'Published')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('pengguna.menu', compact('menus_by_category', 'categories'));
    }
}