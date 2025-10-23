<?php

namespace App\Http\Controllers;
use App\Models\StatusKehadiran;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Models\User;


class StatusKehadiranController extends Controller
{

    public function attendance(Request $request)
    {
        // Ambil nilai 'from_date' dan 'to_date' dari request
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        // Query Appointment dengan filter tarikh jika tersedia
        $reports = Appointment::when($fromDate && $toDate, function ($query) use ($fromDate, $toDate) {
            return $query->whereBetween('tarikh', [$fromDate, $toDate]);
        })->orderBy('tarikh', 'asc')->get();

        $bil = 1;
        $repot = StatusKehadiran::all();

        // Kirim kembali 'from_date' dan 'to_date' ke view untuk mempertahankan nilai
        return view('admin.attendance', compact('reports', 'bil', 'repot', 'fromDate', 'toDate'));
    }




public function store(Request $request)
{

    // $reports = $request->input('nama');

    // foreach ($reports as $index => $nama) {
    //     StatusKehadiran::where('nama', $nama)->update([
    //         'kehadiran' => $request->input("kehadiran.$index"),
    //     ]);
    // }

    $nama = $request->input('nama'); // Array nama
    $no_kp = $request->input('no_kp'); // Array no_kp
    $no_telefon = $request->input('no_telefon'); // Array no_telefon// Array no_tel
    $masa = $request->input('masa'); // Array masa
    $tarikh = $request->input('tarikh'); // Array tarikh
    $simptom = $request->input('simptom'); // Array simptom
    $kehadiran = $request->input('kehadiran'); // Array kehadiran

    // Loop untuk simpan setiap rekod
    for ($i = 0; $i < count($nama); $i++) {
        StatusKehadiran::create([
            'nama' => $nama[$i],
            'no_kp' => $no_kp[$i],
            'no_telefon' => $no_telefon[$i], // Tambahkan no_telefon
            'masa' => $masa[$i],
            'tarikh' => $tarikh[$i],
            'simptom' => $simptom[$i],
            'kehadiran' => $kehadiran[$i],
        ]);
    }

    return redirect()->route('admin.attendance', [
        'from_date' => $request->from_date,
        'to_date' => $request->to_date,
    ])->with('success', 'Kehadiran berjaya disimpan!');
}
}
