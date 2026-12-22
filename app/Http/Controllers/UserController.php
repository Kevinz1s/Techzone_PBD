<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('view_user')->get();

        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $roles = DB::table('view_role')->get();

        return view('admin.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:45|unique:user,username',
            'password' => 'required|string|min:6',
            'idrole' => 'required|exists:role,idrole',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'idrole' => $request->idrole,
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = DB::table('view_role')->get();

        return view('admin.user.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:45',
                Rule::unique('user', 'username')
                    ->ignore($user->iduser, 'iduser'),
            ],
            'password' => 'nullable|string|min:6',
            'idrole' => 'required|exists:role,idrole',
        ]);

        $data = [
            'username' => $request->username,
            'idrole' => $request->idrole,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.user.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->iduser === (int) Auth::id()) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        $digunakan = DB::table('penjualan')
            ->where('iduser', $user->iduser)
            ->exists()
            || DB::table('margin_penjualan')
                ->where('iduser', $user->iduser)
                ->exists();

        if ($digunakan) {
            return back()->with(
                'error',
                'Pengguna memiliki riwayat transaksi atau perubahan margin dan tidak dapat dihapus.'
            );
        }

        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
