<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\Vendor;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaan = Pengadaan::with(['vendor', 'user'])
            ->orderByDesc('idpengadaan')
            ->get();

        return view('admin.pengadaan.index', compact('pengadaan'));
    }

    public function create()
    {
        $vendor = Vendor::where('status', 'A')->get();
        $barang = Barang::where('status', 1)->get();

        return view('admin.pengadaan.create', compact('vendor', 'barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_idvendor' => 'required|exists:vendor,idvendor',
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|exists:barang,idbarang',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|integer|min:1',
        ]);

        $vendor = Vendor::where('idvendor', $request->vendor_idvendor)
            ->where('status', 'A')
            ->exists();

        if (!$vendor) {
            return back()->withErrors([
                'vendor_idvendor' => 'Vendor tidak aktif.'
            ])->withInput();
        }

        try {
            $pengadaanId = DB::transaction(function () use ($request) {

                $pengadaan = Pengadaan::create([
                    'status' => '0',
                    'vendor_idvendor' => $request->vendor_idvendor,
                    'subtotal_nilai' => 0,
                    'ppn' => 0,
                    'total_nilai' => 0,
                    'user_iduser' => Auth::id(),
                ]);

                foreach ($request->items as $item) {

                    $barang = Barang::where('idbarang', $item['idbarang'])
                        ->where('status', 1)
                        ->first();

                    if (!$barang) {
                        throw new \Exception('Ada barang yang tidak aktif.');
                    }

                    $hasil = DB::select(
                        'CALL sp_tambah_detail_pengadaan(?, ?, ?, ?)',
                        [
                            $pengadaan->idpengadaan,
                            $barang->idbarang,
                            $item['harga_satuan'],
                            $item['jumlah'],
                        ]
                    );

                    if (
                        !empty($hasil) &&
                        isset($hasil[0]->pesan) &&
                        $hasil[0]->pesan !== 'Barang berhasil ditambahkan'
                    ) {
                        throw new \Exception($hasil[0]->pesan);
                    }
                }

                return $pengadaan->idpengadaan;
            });

            return redirect()
                ->route('admin.pengadaan.show', $pengadaanId)
                ->with('success', 'Pengadaan dan seluruh barang berhasil disimpan.');

        } catch (\Throwable $e) {
            return back()
                ->with('error', 'Gagal menyimpan pengadaan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Pengadaan $pengadaan)
    {
        $pengadaan->load(['vendor', 'user', 'detail.barang']);

        $barang = Barang::where('status', 1)->get();

        return view('admin.pengadaan.show', compact('pengadaan', 'barang'));
    }

    public function tambahDetail(Request $request, Pengadaan $pengadaan)
    {
        if ((string) $pengadaan->status !== '0') {
            return back()->with(
                'error',
                'Pengadaan sudah selesai dan tidak dapat diubah lagi.'
            );
        }

        $request->validate([
            'idbarang' => 'required|exists:barang,idbarang',
            'harga_satuan' => 'required|integer|min:1',
            'jumlah' => 'required|integer|min:1',
        ]);

        $barangAktif = Barang::where('idbarang', $request->idbarang)
            ->where('status', 1)
            ->exists();

        if (!$barangAktif) {
            return back()->with('error', 'Barang tidak aktif.');
        }

        try {
            $hasilSubtotal = DB::select(
                'SELECT fn_subtotal(?, ?) AS subtotal',
                [
                    $request->jumlah,
                    $request->harga_satuan,
                ]
            );

            $subtotal = $hasilSubtotal[0]->subtotal;

            $hasil = DB::select(
                'CALL sp_tambah_detail_pengadaan(?, ?, ?, ?)',
                [
                    $pengadaan->idpengadaan,
                    $request->idbarang,
                    $request->harga_satuan,
                    $request->jumlah,
                ]
            );

            if (
                !empty($hasil) &&
                isset($hasil[0]->pesan) &&
                $hasil[0]->pesan !== 'Barang berhasil ditambahkan'
            ) {
                return back()->with('error', $hasil[0]->pesan);
            }

            return redirect()
                ->route('admin.pengadaan.show', $pengadaan->idpengadaan)
                ->with(
                    'success',
                    'Barang berhasil ditambahkan ke pengadaan. Subtotal: Rp ' .
                    number_format($subtotal, 0, ',', '.')
                );

        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'Gagal menambahkan barang: ' . $e->getMessage()
            );
        }
    }
}
