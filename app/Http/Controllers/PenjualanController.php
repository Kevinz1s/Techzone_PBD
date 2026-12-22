<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\MarginPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    private function prefix()
    {
        return request()->routeIs('kasir.*') ? 'kasir' : 'admin';
    }

    private function cariPenjualan($id)
    {
        $query = Penjualan::query();

        if ($this->prefix() === 'kasir') {
            $query->where('iduser', Auth::id());
        }

        return $query->findOrFail($id);
    }

    public function index()
    {
        $penjualan = Penjualan::with(['user', 'margin'])
            ->orderByDesc('idpenjualan')
            ->get();

        return view('admin.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $prefix = $this->prefix();

        $margin = MarginPenjualan::where('status', 1)->first();

        if (!$margin) {
            $route = $prefix === 'kasir'
                ? 'kasir.dashboard'
                : 'admin.penjualan.index';

            return redirect()
                ->route($route)
                ->with('error', 'Belum ada margin penjualan yang aktif.');
        }

        return view('admin.penjualan.create', compact('margin', 'prefix'));
    }

    public function store(Request $request)
    {
        $prefix = $this->prefix();

        $margin = MarginPenjualan::where('status', 1)->first();

        if (!$margin) {
            $route = $prefix === 'kasir'
                ? 'kasir.dashboard'
                : 'admin.penjualan.index';

            return redirect()
                ->route($route)
                ->with('error', 'Belum ada margin penjualan yang aktif.');
        }

        $penjualan = Penjualan::create([
            'subtotal_nilai' => 0,
            'ppn' => 0,
            'total_nilai' => 0,
            'iduser' => Auth::id(),
            'idmargin_penjualan' => $margin->idmargin_penjualan,
            'status' => 0
        ]);

        return redirect()
            ->route($prefix . '.penjualan.show', $penjualan->idpenjualan)
            ->with('success', 'Transaksi penjualan berhasil dibuat.');
    }

    public function show($id)
    {
        $prefix = $this->prefix();

        $penjualan = $this->cariPenjualan($id)->load([
            'user',
            'margin',
            'detail.barang'
        ]);

        $barang = Barang::where('status', 1)
            ->orderBy('nama')
            ->get();

        return view('admin.penjualan.show', compact(
            'penjualan',
            'barang',
            'prefix'
        ));
    }

    public function tambahDetail(Request $request, $id)
    {
        $penjualan = $this->cariPenjualan($id);

        $request->validate([
            'idbarang' => 'required|integer|exists:barang,idbarang',
            'jumlah' => 'required|integer|min:1'
        ]);

        if ($penjualan->status == 1) {
            return back()->with('error', 'Transaksi ini sudah selesai.');
        }

        $barang = Barang::where('idbarang', $request->idbarang)
            ->where('status', 1)
            ->first();

        if (!$barang) {
            return back()->with('error', 'Barang tidak aktif atau tidak ditemukan.');
        }

        try {
            // Memanggil Function fn_harga_satuan_jual
            $hasilHarga = DB::select(
                'SELECT fn_harga_satuan_jual(?) AS harga_jual',
                [$request->idbarang]
            );

            $hargaJual = $hasilHarga[0]->harga_jual;

            // Memanggil Stored Procedure sp_tambah_detail_penjualan
            $hasilSP = DB::select(
                'CALL sp_tambah_detail_penjualan(?, ?, ?, ?)',
                [
                    $penjualan->idpenjualan,
                    $request->idbarang,
                    $request->jumlah,
                    $hargaJual
                ]
            );

            if (
                isset($hasilSP[0]->pesan) &&
                $hasilSP[0]->pesan !== 'Penjualan berhasil ditambahkan'
            ) {
                return back()
                    ->with('error', $hasilSP[0]->pesan)
                    ->withInput();
            }

            return redirect()
                ->route($this->prefix() . '.penjualan.show', $id)
                ->with('success', 'Barang berhasil ditambahkan ke penjualan.');

        } catch (\Throwable $e) {
            return back()
                ->with('error', 'Gagal menambahkan barang: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function selesai($id)
    {
        $penjualan = $this->cariPenjualan($id)->load('detail');

        if ($penjualan->status == 1) {
            return back()->with('info', 'Transaksi sudah selesai.');
        }

        if ($penjualan->detail->isEmpty()) {
            return back()->with(
                'error',
                'Tambahkan minimal satu barang sebelum menyelesaikan transaksi.'
            );
        }

        $penjualan->update([
            'status' => 1
        ]);

        return redirect()
            ->route($this->prefix() . '.penjualan.show', $id)
            ->with('success', 'Transaksi berhasil diselesaikan.');
    }
}
