<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $users = User::withCount('pesanans')->orderBy('name')->paginate(10);
        return view('pengguna.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:admin,kasir',
        ]);

        // Cegah admin mengunci dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun sendiri.');
        }

        $user->update($data);

        return back()->with('success', "Peran {$user->name} diubah menjadi {$data['role']}.");
    }
}
