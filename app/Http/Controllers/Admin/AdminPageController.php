<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;

class AdminPageController extends Controller
{
    public function dashboard()
    {
        // Total Produk Terjual
        $totalProduk = Produk::count();

        // Total Transaksi
        $totalTransaksi = Transaksi::count();

        // Total Pendapatan 
        $totalPendapatan = Transaksi::where('status', 'selesai')
            ->sum('total_harga');

        // Total Pembeli (user unik)
        $totalPembeli = Transaksi::select('user_id')
            ->distinct()
            ->count();

        // TRANSAKSI TERBARU
        $transaksiTerbaru = Transaksi::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.pages.dashboard', [
            'totalProduk'       => $totalProduk,
            'totalTransaksi'    => $totalTransaksi,
            'totalPendapatan'   => $totalPendapatan,
            'totalPembeli'      => $totalPembeli,
            'transaksiTerbaru'  => $transaksiTerbaru,
        ]);
    }

    public function dataProduk()
    {
        return view('admin.pages.data_produk');
    }

    public function dataTransaksi()
    {
        return view('admin.pages.data_transaksi');
    }

    public function tambahData()
    {
        return view('admin.pages.tambah_data');
    }
    public function editData()
    {
        return view('admin.pages.edit_data');
    }
}
