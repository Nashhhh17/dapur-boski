<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Digunakan untuk menghapus file lama
use Illuminate\Support\Str; // Digunakan untuk membuat slug
use Carbon\Carbon;
use App\Models\Category;


class MenuController extends Controller
{
    // Tampilkan daftar menu (READ: List)
    public function index(Request $request)
    {
        $search = $request->input('q');

        $menus = Menu::query()
            ->when($search, function($query) use ($search) {
                // Mencari berdasarkan Nama atau Kode Menu
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
            })
            ->latest() // Urutkan dari yang terbaru
            ->paginate(10) // Paginasi 10 item per halaman
            ->withQueryString();

        // Menggunakan view yang sudah kamu desain
        return view('apps.ecommerce.products.list', compact('menus')); 
    }

    // Tampilkan form tambah menu (CREATE: View)
    public function create()
{
    $latestCode = Menu::latest('id')->first()->code ?? 'MNU-0000';
    $newCode = 'MNU-' . str_pad((int)substr($latestCode, 4) + 1, 4, '0', STR_PAD_LEFT);

    $categories = Category::all(); // <-- WAJIB ditambah

    return view('apps.ecommerce.products.create', compact('newCode', 'categories'));
}


    // Simpan data menu baru (CREATE: Store)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // 2MB
            'nutrition_file' => 'nullable|mimes:pdf,jpeg,png,jpg|max:2048', // 2MB
        ]);

        // 1. Upload Foto Menu
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-images', 'public');
        }

        // 2. Upload File Nilai Gizi
        $nutritionPath = null;
        if ($request->hasFile('nutrition_file')) {
            $nutritionPath = $request->file('nutrition_file')->store('nutrition-facts', 'public');
        }

        Menu::create([
            'name' => $request->name,
            'code' => $request->code ?? 'MNU-' . rand(1000, 9999),
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
            'image' => $imagePath,
            'nutrition_file' => $nutritionPath,
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    // Tampilkan form edit menu (UPDATE: View)
    public function edit($id)
{
    $menu = Menu::findOrFail($id);
    $categories = Category::all(); // <-- WAJIB ditambah

    return view('apps.ecommerce.products.create', compact('menu', 'categories'));
}


    // Update data menu (UPDATE: Store)
    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nutrition_file' => 'nullable|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // 1. Update Foto Menu
        if ($request->hasFile('image')) {
            // Hapus file lama jika ada
            if ($menu->image) Storage::disk('public')->delete($menu->image);
            $data['image'] = $request->file('image')->store('menu-images', 'public');
        }

        // 2. Update File Nilai Gizi
        if ($request->hasFile('nutrition_file')) {
            // Hapus file lama jika ada
            if ($menu->nutrition_file) Storage::disk('public')->delete($menu->nutrition_file);
            $data['nutrition_file'] = $request->file('nutrition_file')->store('nutrition-facts', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // Hapus data menu (DELETE)
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Hapus file terkait dari storage sebelum menghapus data
        if ($menu->image) Storage::disk('public')->delete($menu->image);
        if ($menu->nutrition_file) Storage::disk('public')->delete($menu->nutrition_file);
        
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}