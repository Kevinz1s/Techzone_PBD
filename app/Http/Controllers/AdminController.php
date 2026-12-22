<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahBarang = DB::table('barang')->count();
        $jumlahUser = DB::table('user')->count();
        $jumlahVendor = DB::table('vendor')->count();
        $jumlahPenjualan = DB::table('penjualan')->count();

        return view('admin.dashboard', compact(
            'jumlahBarang',
            'jumlahUser',
            'jumlahVendor',
            'jumlahPenjualan'
        ));
    }
}
