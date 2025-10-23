<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Paparkan halaman untuk memadam pengguna dengan senarai pengguna
    public function deleteUserPage()
    {
        // Dapatkan semua pengguna
        $users = User::all(); // Ambil semua rekod pengguna dari database

        // Hantar data pengguna ke view
        return view('admin.delete_user', compact('users'));
    }

    public function deleteUser(Request $request)
    {
        // Validasi input pengguna
        $request->validate([
            'no_kad_pengenalan' => 'required|string',
        ]);

        // Ambil nilai no_kad_pengenalan daripada permintaan
        $noKadPengenalan = $request->input('no_kad_pengenalan');

        // Cari pengguna berdasarkan no_kad_pengenalan
        $user = User::where('no_kad_pengenalan', $noKadPengenalan)->first();

        // Semak sama ada pengguna wujud
        if ($user) {
            // Padamkan pengguna jika wujud
            $user->delete();
            return redirect()->back()->with('message', "Pengguna dengan No Kad Pengenalan $noKadPengenalan telah berjaya dipadamkan.");
        } else {
            // Kembalikan mesej ralat jika pengguna tidak dijumpai
            return redirect()->back()->with('error', "Pengguna dengan No Kad Pengenalan $noKadPengenalan tidak dijumpai.");
        }
    }
}
