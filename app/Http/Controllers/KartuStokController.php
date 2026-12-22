<?php

namespace App\Http\Controllers;

use App\Models\KartuStok;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        $kartuStok = KartuStok::with('barang')
            ->orderByDesc('created_at')
            ->orderByDesc('idkartu_stok')
            ->paginate(15);

        // Mengambil daftar barang yang tercatat pada kartu stok
        $daftarBarang = KartuStok::with('barang')
            ->select('idbarang')
            ->distinct()
            ->get();

        // Memanggil Function fn_stok_barang untuk setiap barang
        foreach ($daftarBarang as $item) {
            $hasilStok = DB::select(
                'SELECT fn_stok_barang(?) AS stok',
                [$item->idbarang]
            );

            $item->stok_tersedia = $hasilStok[0]->stok;
        }

        $totalBarang = $daftarBarang->count();

        $totalMasuk = KartuStok::sum('masuk');

        $totalKeluar = KartuStok::sum('keluar');

        return view('admin.kartu-stok.index', compact(
            'kartuStok',
            'totalBarang',
            'totalMasuk',
            'totalKeluar',
            'daftarBarang'
        ));
    }
}
