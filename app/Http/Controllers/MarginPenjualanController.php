<?php

namespace App\Http\Controllers;

use App\Models\MarginPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        $margin = DB::table('view_margin_penjualan as vm')
            ->leftJoin('user as u', 'vm.iduser', '=', 'u.iduser')
            ->leftJoin('margin_penjualan as mp', 'vm.idmargin_penjualan', '=', 'mp.idmargin_penjualan')
            ->select(
                'vm.*',
                'u.username',
                'mp.created_at'
            )
            ->orderByDesc('vm.idmargin_penjualan')
            ->get();

        return view('admin.margin-penjualan.index', compact('margin'));
    }

    public function create()
    {
        return view('admin.margin-penjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0.01|max:100',
        ]);

        MarginPenjualan::create([
            'persen' => $request->persen,
            'status' => 0,
            'iduser' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.margin-penjualan.index')
            ->with(
                'success',
                'Margin baru berhasil ditambahkan. Silakan aktifkan jika ingin digunakan.'
            );
    }

    public function edit(MarginPenjualan $margin_penjualan)
    {
        return view('admin.margin-penjualan.edit', [
            'margin' => $margin_penjualan
        ]);
    }

    public function update(Request $request, MarginPenjualan $margin_penjualan)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0.01|max:100',
        ]);

        $margin_penjualan->update([
            'persen' => $request->persen,
            'iduser' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.margin-penjualan.index')
            ->with('success', 'Margin berhasil diperbarui.');
    }

    public function aktifkan($id)
    {
        try {
            $hasilSP = DB::select(
                'CALL sp_set_margin_aktif(?)',
                [$id]
            );

            if (
                isset($hasilSP[0]->pesan) &&
                $hasilSP[0]->pesan !== 'Margin berhasil diaktifkan'
            ) {
                return back()->with('error', $hasilSP[0]->pesan);
            }

            return redirect()
                ->route('admin.margin-penjualan.index')
                ->with('success', 'Margin berhasil diaktifkan.');

        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'Gagal mengaktifkan margin: ' . $e->getMessage()
            );
        }
    }
}
