<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ResetController extends Controller
{
    public function resetTable()
    {
        try {
            // Hapus semua data dari tabel
            DB::table('status_kehadirans')->truncate(); // Ganti 'nama_tabel' dengan nama tabel Anda

            // Kembalikan respon sukses
            return response()->json(['success' => true], 200);
        } catch (\Exception $e) {
            // Tangani error dan kembalikan respon gagal
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
