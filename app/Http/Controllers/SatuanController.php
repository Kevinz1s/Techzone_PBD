<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        $satuan = DB::table('view_satuan')
            ->where('status', 1)
            ->get();

        return view('admin.satuan.index', compact('satuan'));
    }

    public function create()
    {
        return view('admin.satuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
        ]);

        Satuan::create([
            'nama_satuan' => $request->nama_satuan,
            'status' => 1,
        ]);

        return redirect()->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function edit(Satuan $satuan)
    {
        return view('admin.satuan.edit', compact('satuan'));
    }

    public function update(Request $request, Satuan $satuan)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
        ]);

        $satuan->update([
            'nama_satuan' => $request->nama_satuan,
        ]);

        return redirect()->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Satuan $satuan)
    {
        $digunakan = $satuan->barang()->exists();

        if ($digunakan) {
            return back()->with(
                'error',
                'Satuan masih digunakan oleh barang dan tidak dapat dinonaktifkan.'
            );
        }

        $satuan->update([
            'status' => 0,
        ]);

        return redirect()->route('admin.satuan.index')
            ->with('success', 'Satuan berhasil dinonaktifkan.');
    }
}
