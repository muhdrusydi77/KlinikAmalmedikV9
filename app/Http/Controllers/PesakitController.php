<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;

class PesakitController extends Controller
{
    /**
     * Menampilkan maklumat pengguna bersama janji temu mereka.
     */
    public function index(Request $request)
    {
        // Mengambil semua janji temu yang berkaitan dengan pengguna dan urutkan berdasarkan tarikh secara menurun (newest first)
        $appointments = Appointment::where('no_kp', auth()->user()->no_kad_pengenalan)
                                   ->orderBy('tarikh', 'desc') // Urutkan berdasarkan tarikh (desc = terbaru dulu)
                                   ->get();

        // Mengirimkan data janji temu ke view
        return view('pesakit.index', compact('appointments'));
    }
}
