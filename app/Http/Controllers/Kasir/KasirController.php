<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class KasirController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('kasir.transaksi', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'qty' => 'required|integer|min:1',
        ]);
        dd($request->all());

        //  Ambil produk dari DB
        $produk = Produk::findOrFail($request->produk_id);

        // Hitung subtotal (INI KUNCI)
        $subtotal = $produk->harga * $request->qty;

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'user_id' => auth()->id() ?? 1,
            'total_harga' => $subtotal,
            'status' => 'selesai',
        ]);

        //  Simpan detail transaksi
        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'qty' => $request->qty,
            'harga' => $produk->harga,
            'subtotal' => $subtotal,
        ]);

        return back()->with('success', 'Transaksi berhasil');
    }
}
