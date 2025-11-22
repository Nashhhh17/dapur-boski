<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Statistik Pesanan
        $pesananBaru = Order::where('order_status', 'Pending')->count();
        $pesananDiproses = Order::whereIn('order_status', ['Processing', 'Confirmed'])->count();
        $pesananSelesai = Order::where('order_status', 'Completed')->count();
        
        // Total Pendapatan Bulan Ini
        $totalPendapatanBulanIni = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('payment_status', 'Paid')
            ->sum('total_price');
        
        // Total Pendapatan Bulan Lalu
        $totalPendapatanBulanLalu = Order::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->where('payment_status', 'Paid')
            ->sum('total_price');
        
        // Persentase Kenaikan Pendapatan
        $persentasePendapatan = $totalPendapatanBulanLalu > 0 
            ? round((($totalPendapatanBulanIni - $totalPendapatanBulanLalu) / $totalPendapatanBulanLalu) * 100, 1)
            : 0;
        
        // Menu Terjual Minggu Ini
        $menuTerjualMingguIni = OrderItem::whereHas('order', function($query) {
                $query->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->where('payment_status', 'Paid');
            })
            ->sum('qty');
        
        // Menu Terjual Minggu Lalu
        $menuTerjualMingguLalu = OrderItem::whereHas('order', function($query) {
                $query->whereBetween('created_at', [
                    Carbon::now()->subWeek()->startOfWeek(),
                    Carbon::now()->subWeek()->endOfWeek()
                ])->where('payment_status', 'Paid');
            })
            ->sum('qty');
        
        // Persentase Kenaikan Menu Terjual
        $persentaseMenu = $menuTerjualMingguLalu > 0 
            ? round((($menuTerjualMingguIni - $menuTerjualMingguLalu) / $menuTerjualMingguLalu) * 100, 1)
            : 0;
        
        // Data Grafik Pesanan Bulanan (12 bulan terakhir)
        $grafikPesanan = [];
        for ($i = 11; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $grafikPesanan[] = [
                'bulan' => $bulan->format('M Y'),
                'completed' => Order::whereMonth('created_at', $bulan->month)
                    ->whereYear('created_at', $bulan->year)
                    ->where('order_status', 'Completed')
                    ->count(),
                'cancelled' => Order::whereMonth('created_at', $bulan->month)
                    ->whereYear('created_at', $bulan->year)
                    ->where('order_status', 'Cancelled')
                    ->count(),
            ];
        }
        
        // Pesanan Terbaru (10 pesanan terakhir)
        $pesananTerbaru = Order::with('orderItems')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
    
        // Jadwal Pengiriman (Pesanan dengan event_date di masa depan)
        $jadwalPengiriman = Order::with('orderItems') // <--- INI KUNCINYA
            ->where('event_date', '>=', Carbon::today())
            ->where('order_status', '!=', 'Cancelled')
            ->orderBy('event_date', 'asc')
            ->orderBy('event_time', 'asc')
            ->take(5)
            ->get();
        
        return view('dashboard.home', compact(
            'pesananBaru',
            'pesananDiproses', 
            'pesananSelesai',
            'totalPendapatanBulanIni',
            'persentasePendapatan',
            'menuTerjualMingguIni',
            'persentaseMenu',
            'grafikPesanan',
            'pesananTerbaru',
            'jadwalPengiriman'
        ));
    }

    /**
     * Show analytics dashboard
     */
    public function analytics()
    {
        return view('dashboard.analytics');
    }

    /**
     * Show ecommerce dashboard
     */
    public function ecommerce()
    {
        return view('dashboard.ecommerce');
    }

    /**
     * Show email dashboard
     */
    public function email()
    {
        return view('dashboard.email');
    }

    /**
     * Show social media dashboard
     */
    public function socialMedia()
    {
        return view('dashboard.social-media');
    }
}