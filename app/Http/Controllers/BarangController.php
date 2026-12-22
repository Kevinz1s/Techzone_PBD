<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barang = DB::table('view_barang')
            ->leftJoin(
                'view_satuan',
                'view_barang.idsatuan',
                '=',
                'view_satuan.idsatuan'
            )
            ->select(
                'view_barang.*',
                'view_satuan.nama_satuan'
            )
            ->where('view_barang.status', 1)
            ->get();

        return view('admin.barang.index', compact('barang'));
    }

    public function create()
    {
        $satuan = Satuan::where('status', 1)->get();

        return view('admin.barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:P,K',
            'nama' => 'required|string|max:45',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga' => 'required|integer|min:0',
        ]);

        Barang::create([
            'jenis' => $request->jenis,
            'nama' => $request->nama,
            'idsatuan' => $request->idsatuan,
            'status' => 1,
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $satuan = Satuan::where('status', 1)->get();

        return view('admin.barang.edit', compact('barang', 'satuan'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'jenis' => 'required|in:P,K',
            'nama' => 'required|string|max:45',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga' => 'required|integer|min:0',
        ]);

        $barang->update([
            'jenis' => $request->jenis,
            'nama' => $request->nama,
            'idsatuan' => $request->idsatuan,
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->update([
            'status' => 0
        ]);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dinonaktifkan.');
    }
}
