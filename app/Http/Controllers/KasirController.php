<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    public function dashboard()
    {
        $penjualan = Penjualan::where('iduser', Auth::id())
            ->orderByDesc('idpenjualan')
            ->get();

        $totalTransaksi = $penjualan->count();

        $transaksiProses = $penjualan
            ->where('status', 0)
            ->count();

        $transaksiSelesai = $penjualan
            ->where('status', 1)
            ->count();

        $totalPendapatan = $penjualan
            ->where('status', 1)
            ->sum('total_nilai');

        return view('kasir.dashboard', compact(
            'penjualan',
            'totalTransaksi',
            'transaksiProses',
            'transaksiSelesai',
            'totalPendapatan'
        ));
    }
}
