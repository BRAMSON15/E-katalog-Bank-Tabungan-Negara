<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $lantai = $request->get('lantai', 'all');

        $query = User::where('role', 'user')->withCount('permintaans');

        if ($lantai !== 'all') {
            $query->where('lantai', $lantai);
        }

        $users = $query->latest()->get();

        return view('admin.user.index', compact('users', 'lantai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'    => 'required|string|max:50|unique:users,username',
            'nama_bidang' => 'required|string|max:100',
            'lantai'      => 'required|in:1,2,3',
            'password'    => 'required|string|min:6',
        ]);

        User::create([
            'username'    => $request->username,
            'nama_bidang' => $request->nama_bidang,
            'lantai'      => $request->lantai,
            'role'        => 'user',
            'password'    => Hash::make($request->password),
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username'    => 'required|string|max:50|unique:users,username,' . $user->id,
            'nama_bidang' => 'required|string|max:100',
            'lantai'      => 'required|in:1,2,3',
            'password'    => 'nullable|string|min:6',
        ]);

        $data = [
            'username'    => $request->username,
            'nama_bidang' => $request->nama_bidang,
            'lantai'      => $request->lantai,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Tidak dapat menghapus akun admin.');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}
