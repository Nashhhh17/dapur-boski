<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\Admin\TestimonialController; // Tambahan untuk Testimoni
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\LandingController;

Route::get('/', function () {
    return view('auth.login');
});

Route::group(['middleware' => ['auth', 'is_admin']], function()
{
    Route::get('home',function()
    {
        return view('dashboard.home');
    });
});

Auth::routes();

Route::group(['namespace' => 'App\Http\Controllers\Auth'],function()
{
    // -----------------------------login----------------------------------------//
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate');
        Route::get('/logout', 'logout')->name('logout');
        Route::get('logout/page', 'logoutPage')->name('logout/page');
    });

// ------------------------------ register ----------------------------------//
    Route::controller(RegisterController::class)->group(function () {
        // Ganti 'register' jadi 'showRegistrationForm'
        Route::get('/register', 'showRegistrationForm')->name('register');
        
        // Ganti 'storeUser' jadi 'register'
        Route::post('/register', 'register'); 
    });

    // ----------------------------- forget password ----------------------------//
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forget-password', 'getEmail')->name('forget-password');
        Route::post('forget-password', 'postEmail')->name('forget-password');    
    });

    // ----------------------------- reset password -----------------------------//
    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('reset-password/{token}', 'getPassword');
        Route::post('reset-password', 'updatePassword');    
    });
});

Route::group(['namespace' => 'App\Http\Controllers'],function()
{
    Route::middleware('auth')->group(function () {
        // --------------------- main dashboard ------------------//
        Route::controller(HomeController::class)->group(function () {
            Route::get('/home', 'index')->name('home');
            Route::get('analytics', 'analytics')->name('analytics');
            Route::get('ecommerce', 'ecommerce')->name('ecommerce');
            Route::get('email', 'email')->name('email');
            Route::get('social-media', 'socialMedia')->name('social-media');
        });

        // D. KATEGORI
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

        // ------------------------ apps ------------------------//
        Route::prefix('app')->controller(AppsController::class)->group(function () {
            Route::get('chat', 'chat')->name('app/chat');
            Route::get('mailbox', 'mailbox')->name('app/mailbox');
            Route::get('calendar', [App\Http\Controllers\Admin\OrderController::class, 'calendar'])->name('app/calendar');
        });
        // 4. PENGATURAN WEBSITE (Khusus Dapur Boski)
    Route::get('/website-settings', function() {
         return view('apps.website-settings');
    })->name('admin.website.settings');

        // =======================================================================
        // MANAJEMEN MENU: MENGGANTIKAN ROUTE PRODUCTS BAWAAN TEMPLATE
        // =======================================================================
        Route::resource('admin/menus', \App\Http\Controllers\Admin\MenuController::class)->names('admin.menus');

        // * Alias untuk link lama (Optional, jika masih ada link lama yang memanggil)
        Route::get('app/ecommerce/products/list', [MenuController::class, 'index'])->name('app/ecommerce/products/list');
        Route::get('app/ecommerce/products/create', [MenuController::class, 'create'])->name('app/ecommerce/products/create');
        // =======================================================================

        // ---------------------- ecommerce ---------------------//
Route::prefix('app/ecommerce')->controller(EcommerceController::class)->group(function () {
    Route::get('cart', 'cart')->name('app/ecommerce/cart');
    Route::get('checkout', 'checkOut')->name('app/ecommerce/checkout');
    
    // --- INI BIANG KEROKNYA (Hapus atau matikan baris ini) ---
    // Route::get('orders', 'orders')->name('app/ecommerce/orders'); 

    // --- GANTI DENGAN BARIS INI (Panggil Controller Baru) ---
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('app/ecommerce/orders');

    Route::get('order-overview', 'orderOverview')->name('app/ecommerce/order-overview');
    Route::get('sellers', 'sellers')->name('app/ecommerce/sellers');
});

        Route::controller(OrderController::class)->prefix('admin/orders')->name('admin.orders.')->group(function () {
    // Create form
    Route::get('/create', 'create')->name('create');

    // Store
    Route::post('/', 'store')->name('store');

    // Index
    Route::get('/', 'index')->name('index');
    // Update Status Pesanan
    Route::put('/{id}/status', 'updateStatus')->name('updateStatus');
});


        // ==========================================================
        // [KHUSUS DAPUR BOSKI] ADDED ROUTES
        // ==========================================================
        
        // 1. Halaman Buat Pesanan Manual
        Route::get('/admin/orders/create', [OrderController::class, 'create'])->name('admin.orders.create');
        
        //update
        // Tambahkan route ini di routes/web.php dalam group middleware auth

// Route untuk mendapatkan detail order (JSON)
Route::get('/admin/orders/{id}/detail', function($id) {
    $order = \App\Models\Order::with('orderItems')->findOrFail($id);

    return response()->json([
        'id'             => $order->id,
        'customer_name'  => $order->customer_name,
        'whatsapp'       => $order->whatsapp,
        'address'        => $order->address,
        'event_date'     => \Carbon\Carbon::parse($order->event_date)->format('d M Y'),
        'event_time'     => \Carbon\Carbon::parse($order->event_time)->format('H:i'),
        'service_type'   => $order->service_type,
        'payment_method' => $order->payment_method,
        'payment_status' => $order->payment_status,
        'notes'          => $order->notes,
        'orderItems'     => $order->orderItems, // ← Pakai camelCase
    ]);
})->name('admin.orders.detail');

// Route untuk update order dari modal
Route::put('/admin/orders/{id}/update-full', [OrderController::class, 'updateFull'])->name('admin.orders.updateFull');



        Route::put('/admin/orders/{id}/update-full', [OrderController::class, 'updateFull']);


        // 2. Redirect Index (Supaya tombol back tidak error)
        Route::get('/admin/orders', function() {
             return redirect()->route('app/ecommerce/orders');
        })->name('admin.orders.index');

        // 3. Testimoni (Pastikan controller & view sudah dibuat)
        // D. TESTIMONI
    Route::controller(\App\Http\Controllers\Admin\TestimonialController::class)
        ->prefix('testimonials')->name('testimonials.')->group(function() {
            
            Route::get('/', 'index')->name('index');
            Route::put('/{id}/status', 'updateStatus')->name('updateStatus');
            Route::delete('/{id}', 'destroy')->name('destroy');
            
    });

        // ==========================================================

    });

    // -------------------------- HR ----------------------//
    Route::middleware('auth')->prefix('hr')->group(function () {
        Route::controller(HRController::class)->group(function () {
            Route::get('employee/list', 'employeeList')->name('hr/employee/list');
            Route::get('holidays', 'holidays')->name('hr/holidays');
            Route::get('department', 'department')->name('hr/department');

            Route::prefix('leaves-manage')->group(function () {
                Route::get('leave-employee', 'leaveEmployee')->name('hr/leaves-manage/leave-employee');
                Route::get('create-leave-employee', 'createLeaveEmployee')->name('hr/leaves-manage/create-leave-employee');
                Route::get('leave', 'leave')->name('hr/leaves-manage/leave');
                Route::get('create-leave', 'createLeave')->name('hr/leaves-manage/create-leave');
            });

            Route::prefix('attendance')->group(function () {
                Route::get('attendance', 'attendance')->name('hr/attendance/attendance');
                Route::get('attendance-main', 'attendanceMain')->name('hr/attendance/attendance-main');
            });

            Route::prefix('sales')->group(function () {
                Route::get('estimates', 'estimates')->name('hr/sales/estimates');
                Route::get('payments', 'payments')->name('hr/sales/payments');
                Route::get('expenses', 'expenses')->name('hr/sales/expenses');
            });

            Route::prefix('payroll')->group(function () {
                Route::get('employee-salary', 'employeeSalary')->name('hr/payroll/employee-salary');
                Route::get('payslip', 'payslip')->name('hr/payroll/payslip');
                Route::get('create-payslip', 'createPayslip')->name('hr/payroll/create-payslip');
            });
        });
    });

    // ---------------------- Socials ----------------------//
    Route::middleware('auth')->prefix('social')->group(function () {
        Route::controller(SocialController::class)->group(function () {
            Route::get('friends', 'friends')->name('social/friends');
            Route::get('event', 'event')->name('social/event');
            Route::get('video', 'video')->name('social/video');
            Route::get('marketplace', 'marketPlace')->name('social/marketplace');
        });
    });

    // ---------------------- Invoices ----------------------//
    Route::middleware('auth')->prefix('invoice')->group(function () {
        Route::controller(InvoiceController::class)->group(function () {
            Route::get('list', 'list')->name('invoice/list');
            Route::get('add-new', 'addNew')->name('invoice/add-new');
            Route::get('overview', 'overview')->name('invoice/overview');
        });
    });

    // ---------------------- Users ----------------------//
    Route::middleware('auth')->prefix('user')->group(function () {
        Route::controller(UserController::class)->group(function () {
            Route::get('list', 'list')->name('user/list');
            Route::get('grid', 'grid')->name('user/grid');
        });
    });

    // ---------------------- Pages ----------------------//
    Route::middleware('auth')->prefix('page')->group(function () {
        Route::controller(PagesController::class)->group(function () {
            Route::get('account-settings', 'accountSettings')->name('page/account-settings');
            Route::get('account', 'account')->name('page/account');
        });
    });

    // HALAMAN DEPAN (Publik)
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/order-now', [LandingController::class, 'storePublicOrder'])->name('public.order.store');
});

Route::get('/tentang-kami', function () {
    return view('pengguna.tentang-kami'); // Sesuaikan dengan lokasi file blade tentang kamu
})->name('tentang');

Route::get('/menu', [LandingController::class, 'menu'])->name('menu');

Route::get('/contact', function () {
    return view('pengguna.contact');
})->name('contact');

