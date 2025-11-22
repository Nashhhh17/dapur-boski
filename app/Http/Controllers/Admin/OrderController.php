<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;

class OrderController extends Controller
{
    /**
     * 1. Index - daftar pesanan (dipanggil oleh route app/ecommerce/orders)
     */
    public function index()
    {
        // Gunakan status lowercase untuk konsistensi penyimpanan & query
        $stats = [
            'total_pending'    => Order::where('order_status', 'pending')->count(),
            'total_cooking'    => Order::where('order_status', 'cooking')->count(),
            'total_ready'      => Order::where('order_status', 'ready')->count(),
            'total_done'       => Order::where('order_status', 'done')->count(),
            'total_delivery'   => Order::where('order_status', 'delivery')->count(),
            'total_completed'  => Order::where('order_status', 'completed')->count(),
        ];

        $orders = Order::orderBy('created_at', 'desc')->get();

        return view('apps.ecommerce.orders', compact('orders', 'stats'));
    }

    /**
     * 2. Create - tampilkan form pembuatan pesanan manual
     */
    public function create()
    {
        $menus = Menu::where('status', 'Published')->get();
        return view('apps.ecommerce.orders.create', compact('menus'));
    }

    /**
     * 3. Store - simpan pesanan baru dari form manual
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:50',
            'customer_address' => 'nullable|string',
            'event_date'       => 'required|date',
            'event_time'       => 'required',
            'service_type'     => 'nullable|string',
            'payment_method'   => 'required|string',
            'payment_status'   => 'required|string',
            'admin_note'       => 'nullable|string',
            'grand_total'      => 'required|numeric',
            'items'            => 'nullable|array',
        ]);

        DB::beginTransaction();
        try {
            // buat kode order
            $orderCode = 'ORD-' . strtoupper(Str::random(6));

            // simpan order (normalisasi status jadi lowercase)
            $order = Order::create([
                'order_code'      => $orderCode,
                'customer_name'   => $validated['customer_name'],
                'whatsapp'        => $validated['customer_phone'],
                'address'         => $validated['customer_address'] ?? null,
                'total_price'     => $validated['grand_total'],
                'notes'           => $validated['admin_note'] ?? null,
                'event_date'      => Carbon::parse($validated['event_date'])->format('Y-m-d'),
                'event_time'      => $validated['event_time'],
                'service_type'    => $validated['service_type'] ?? null,
                'payment_method'  => $validated['payment_method'],
                'payment_status'  => $validated['payment_status'],
                'order_status'    => 'pending', // simpan lowercase
            ]);

            // simpan item jika ada
            if ($request->has('items') && is_array($request->items)) {
                foreach ($request->items as $item) {
                    if (!isset($item['name']) || !$item['name']) {
                        continue;
                    }

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'menu_name'  => $item['name'],
                        'qty'        => isset($item['qty']) ? (int)$item['qty'] : 1,
                        'price'      => isset($item['price']) ? (float)$item['price'] : 0,
                        'line_total' => (isset($item['qty']) ? (int)$item['qty'] : 1) * (isset($item['price']) ? (float)$item['price'] : 0),
                    ]);
                }
            }

            DB::commit();

            // Redirect ke route yang sudah ada di routes/web.php (app/ecommerce/orders)
            return redirect()->route('app/ecommerce/orders')->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan: ' . $th->getMessage()]);
        }
    }

    /**
     * 4. detail() - mengembalikan JSON detail order untuk modal
     *    Route: GET /admin/orders/{id}/detail -> name: admin.orders.detail
     */
    public function detail($id)
    {
        $order = Order::with('orderItems')->findOrFail($id);

        // format tanggal/jam agar nyaman di frontend
        return response()->json([
            'id'             => $order->id,
            'customer_name'  => $order->customer_name,
            'whatsapp'       => $order->whatsapp,
            'address'        => $order->address,
            'event_date'     => $order->event_date ? Carbon::parse($order->event_date)->format('d M Y') : null,
            'event_time'     => $order->event_time ? Carbon::parse($order->event_time)->format('H:i') : null,
            'service_type'   => $order->service_type,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'notes'          => $order->notes,
            // include order items (frontend expects array key orderItems)
            'orderItems'     => $order->orderItems->map(function($it) {
                return [
                    'id'        => $it->id,
                    'menu_name' => $it->menu_name,
                    'qty'       => $it->qty,
                    'price'     => $it->price,
                    'line_total'=> $it->line_total,
                ];
            })->toArray(),
        ]);
    }

    /**
     * 5. updateStatus - update status via small form khusus
     *    Route: PUT /admin/orders/{id}/status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|string',
        ]);

        $order = Order::findOrFail($id);

        // normalisasi status ke lowercase
        $order->update(['order_status' => strtolower($request->order_status)]);

        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }

    /**
     * 6. calendar - format event untuk fullcalendar
     */
    public function calendar()
    {
        $orders = Order::whereNotNull('event_date')->get();

        $events = $orders->map(function($order) {
            $className = match($order->order_status) {
                'pending'   => 'bg-yellow-100 text-yellow-600',
                'cooking'   => 'bg-blue-100 text-blue-600',
                'delivery'  => 'bg-green-100 text-green-600',
                'completed' => 'bg-purple-100 text-purple-600',
                'cancelled' => 'bg-red-100 text-red-600',
                default     => 'bg-slate-100 text-slate-600',
            };

            return [
                'id' => $order->id,
                'title' => $order->customer_name . ' (' . ($order->service_type ?? '-') . ')',
                'start' => $order->event_date,
                'className' => $className,
                'extendedProps' => [
                    'status' => $order->order_status,
                    'total' => number_format($order->total_price, 0, ',', '.')
                ]
            ];
        });

        return view('apps.calendar', compact('events'));
    }

    /**
     * 7. updateFull - update seluruh detail order dari modal (form lengkap)
     *    Route: PUT /admin/orders/{id}/update-full
     */
    public function updateFull(Request $request, $id)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string',
            'whatsapp'      => 'nullable|string',
            'address'       => 'nullable|string',
            'event_date'    => 'required|date',
            'event_time'    => 'required',
            'service_type'  => 'nullable|string',
            'order_status'  => 'required|string',
            'payment_method'=> 'required|string',
            'payment_status'=> 'required|string',
            'admin_note'    => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'customer_name'  => $validated['customer_name'],
            'whatsapp'       => $validated['whatsapp'] ?? null,
            'address'        => $validated['address'] ?? null,
            'event_date'     => Carbon::parse($validated['event_date'])->format('Y-m-d'),
            'event_time'     => $validated['event_time'],
            'service_type'   => $validated['service_type'] ?? null,
            'order_status'   => strtolower($validated['order_status']),
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_status'],
            'notes'          => $validated['admin_note'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Detail pesanan berhasil diperbarui!');
    }
}
