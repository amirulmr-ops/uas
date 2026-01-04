<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        // fitur search
        if ($request->search) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // gunakan pagination agar links() tidak error
        $produk = $query->paginate(10)->withQueryString();

        return view('admin.pages.data_produk', compact('produk'));
    }

    public function create()
    {
        $kategori = Kategori::all(); // PENTING, ambil semua kategori
        return view('admin.pages.tambah_data', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'kategori_id' => 'required',
            'status'      => 'required',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $gambarName = null;
        if ($request->hasFile('gambar')) {
            $gambarName = time() . '.' . $request->gambar->extension();
            $request->gambar->storeAs('public/produk', $gambarName);
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'kategori_id' => $request->kategori_id,
            'status'      => $request->status,
            'gambar'      => $gambarName,
        ]);

        return redirect('/data_produk')->with('success', 'Produk berhasil ditambahkan');
    }
        
}
