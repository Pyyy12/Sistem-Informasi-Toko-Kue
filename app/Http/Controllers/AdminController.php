<?php

namespace App\Http\Controllers;

use App\Models\Cake;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Halaman Dashboard Admin
    public function index()
    {
        $cakes = Cake::latest()->get();
        $orders = Order::latest()->get();
        return view('admin.dashboard', compact('cakes', 'orders'));
    }

    // Proses Simpan Kue Baru
    public function storeCake(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'required',
        ]);

        // Simpan Foto
        $imagePath = $request->file('image')->store('cakes', 'public');

        Cake::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Kue berhasil ditambahkan!');
    }

    // Hapus Kue
    public function destroyCake($id)
    {
        $cake = Cake::findOrFail($id);
        Storage::disk('public')->delete($cake->image);
        $cake->delete();

        return back()->with('success', 'Kue berhasil dihapus!');
    }
}