<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data terbaru + Filter Status jika ada
        $testimonials = Testimonial::when($request->status, function($q) use ($request){
            $q->where('status', $request->status);
        })->latest()->paginate(10);

        // Hitung Statistik untuk Header
        $total = Testimonial::count();
        $pending = Testimonial::where('status', 'Pending')->count();
        $avgRating = number_format(Testimonial::avg('rating'), 1);

        return view('apps.testimonials.index', compact('testimonials', 'total', 'pending', 'avgRating'));
    }

    // Fungsi untuk Publish / Hide / Pending
    public function updateStatus(Request $request, $id)
    {
        $testi = Testimonial::findOrFail($id);
        $testi->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Status ulasan diperbarui!');
    }

    public function destroy($id)
    {
        Testimonial::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus!');
    }
}