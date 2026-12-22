<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $vendor = DB::table('view_vendor')
            ->where('status', 'A')
            ->get();

        return view('admin.vendor.index', compact('vendor'));
    }

    public function create()
    {
        return view('admin.vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:255',
            'badan_hukum' => 'nullable|in:Y,N',
        ]);

        Vendor::create([
            'nama_vendor' => $request->nama_vendor,
            'badan_hukum' => $request->badan_hukum,
            'status' => 'A',
        ]);

        return redirect()->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil ditambahkan.');
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendor.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $request->validate([
            'nama_vendor' => 'required|string|max:255',
            'badan_hukum' => 'nullable|in:Y,N',
        ]);

        $vendor->update([
            'nama_vendor' => $request->nama_vendor,
            'badan_hukum' => $request->badan_hukum,
        ]);

        return redirect()->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil diperbarui.');
    }

    public function destroy(Vendor $vendor)
    {
        $digunakan = DB::table('pengadaan')
            ->where('vendor_idvendor', $vendor->idvendor)
            ->exists();

        if ($digunakan) {
            return back()->with(
                'error',
                'Vendor sudah digunakan dalam pengadaan dan tidak dapat dinonaktifkan.'
            );
        }

        $vendor->update([
            'status' => 'N'
        ]);

        return redirect()->route('admin.vendor.index')
            ->with('success', 'Vendor berhasil dinonaktifkan.');
    }
}
