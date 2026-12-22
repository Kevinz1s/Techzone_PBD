<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaan = Penerimaan::with([
            'pengadaan.vendor',
            'user'
        ])
            ->orderByDesc('idpenerimaan')
            ->get();

        return view('admin.penerimaan.index', compact('penerimaan'));
    }

    public function create()
    {
        $pengadaan = Pengadaan::with('vendor')
            ->where('status', '0')
            ->orderByDesc('idpengadaan')
            ->get();

        return view('admin.penerimaan.create', compact('pengadaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|exists:pengadaan,idpengadaan'
        ]);

        $pengadaan = Pengadaan::findOrFail($request->idpengadaan);

        if ($pengadaan->status == '1') {
            return back()
                ->with('error', 'Pengadaan ini sudah selesai diterima.');
        }

        $existing = Penerimaan::where(
            'idpengadaan',
            $pengadaan->idpengadaan
        )->first();

        if ($existing) {
            return redirect()
                ->route('admin.penerimaan.show', $existing->idpenerimaan)
                ->with('info', 'Penerimaan untuk pengadaan ini sudah tersedia.');
        }

        $penerimaan = Penerimaan::create([
            'status' => '0',
            'idpengadaan' => $pengadaan->idpengadaan,
            'iduser' => Auth::id()
        ]);

        return redirect()
            ->route('admin.penerimaan.show', $penerimaan->idpenerimaan)
            ->with('success', 'Penerimaan berhasil dibuat.');
    }

    public function show($id)
    {
        $penerimaan = Penerimaan::with([
            'pengadaan.vendor',
            'pengadaan.detail.barang',
            'detail.barang',
            'user'
        ])->findOrFail($id);

        return view('admin.penerimaan.show', compact('penerimaan'));
    }

    public function tambahDetail(Request $request, $id)
    {
        $request->validate([
            'idbarang' => 'required|integer|exists:barang,idbarang',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer|min:1'
        ]);

        $penerimaan = Penerimaan::with([
            'pengadaan.detail'
        ])->findOrFail($id);

        if ($penerimaan->pengadaan->status == '1') {
            return back()->with(
                'error',
                'Pengadaan sudah selesai diterima. Tidak dapat menambahkan barang lagi.'
            );
        }

        $barangDipesan = $penerimaan->pengadaan->detail
            ->contains('idbarang', $request->idbarang);

        if (!$barangDipesan) {
            return back()
                ->withErrors([
                    'idbarang' => 'Barang tidak termasuk dalam pengadaan ini.'
                ])
                ->withInput();
        }

        try {
            // Memanggil Function fn_qty_sisa_terima
            $hasilSisa = DB::select(
                'SELECT fn_qty_sisa_terima(?, ?) AS sisa',
                [
                    $penerimaan->idpengadaan,
                    $request->idbarang
                ]
            );

            $sisa = (int) $hasilSisa[0]->sisa;

            if ($request->jumlah > $sisa) {
                return back()
                    ->withErrors([
                        'jumlah' => 'Jumlah penerimaan melebihi sisa pesanan. Sisa barang: ' . $sisa
                    ])
                    ->withInput();
            }

            // Memanggil Function fn_subtotal
            $hasilSubtotal = DB::select(
                'SELECT fn_subtotal(?, ?) AS subtotal',
                [
                    $request->jumlah,
                    $request->harga_satuan
                ]
            );

            $subtotal = (int) $hasilSubtotal[0]->subtotal;

            // Memanggil Stored Procedure penerimaan
           $hasilSP = DB::select(
            'CALL sp_tambah_detail_penerimaan(?, ?, ?, ?)',
            [
                $penerimaan->idpenerimaan,
                $request->idbarang,
                $request->jumlah,
                $request->harga_satuan
            ]
            );

            if (
                isset($hasilSP[0]->pesan) &&
                $hasilSP[0]->pesan !== 'Penerimaan berhasil ditambahkan'
            ) {
                return back()
                    ->withErrors(['proses' => $hasilSP[0]->pesan])
                    ->withInput();
            }

            // Memanggil Function fn_status_pengadaan
            $hasilStatus = DB::select(
                'SELECT fn_status_pengadaan(?) AS status_pengadaan',
                [$penerimaan->idpengadaan]
            );

            $statusPengadaan = $hasilStatus[0]->status_pengadaan;

            return redirect()
                ->route('admin.penerimaan.show', $id)
                ->with(
                    'success',
                    'Detail penerimaan berhasil ditambahkan. Subtotal: Rp ' .
                    number_format($subtotal, 0, ',', '.') .
                    '. Status pengadaan: ' . $statusPengadaan
                );

        } catch (\Throwable $e) {
            return back()
                ->withErrors([
                    'proses' => $e->getMessage()
                ])
                ->withInput();
        }
    }
}
