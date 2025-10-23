<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;

class JanjiTemuController extends Controller
{
    public function create(Request $request)
    {
        // Dapatkan tanggal yang dipilih dari permintaan atau default ke hari ini
        $tarikh = $request->input('tarikh', date('Y-m-d'));

        // Jam-jam yang tersedia untuk janji temu
        $availableTimes = ['09:00 AM', '10:00 AM', '11:00 AM','12:00 PM', '02:00 PM', '03:00 PM','04:00 PM', '05:00 PM', '06:00 PM','07:00 PM', '08:00 PM'];

        // Dapatkan waktu yang sudah dipesan pada tanggal tertentu
        $unavailableTimes = Appointment::where('tarikh', $tarikh)->pluck('Masa')->toArray();

        // Mengidentifikasi tanggal yang penuh berdasarkan ketersediaan waktu
        $fullDates = Appointment::select('tarikh')
            ->groupBy('tarikh')
            ->havingRaw('COUNT(DISTINCT Masa) = ?', [count($availableTimes)])
            ->pluck('tarikh')
            ->toArray();

        // Buat array yang menyimpan setiap tanggal dan waktu terpesan
        $bookedSlots = [];
        $appointments = Appointment::all();

        foreach ($appointments as $appointment) {
            $date = $appointment->tarikh;
            $time = $appointment->Masa;

            if (!isset($bookedSlots[$date])) {
                $bookedSlots[$date] = [];
            }
            $bookedSlots[$date][] = $time;
        }

        return view('appointment.create', compact('tarikh', 'unavailableTimes', 'fullDates', 'bookedSlots'));
    }

    public function store(Request $request)
    {
        // Simpan data janji temu ke dalam database
        $input = $request->all();
        Appointment::create($input);

        // Redirect ke halaman create dengan pesan sukses
        return redirect()->route("pesakit.index")->with("success", "Janji temu berjaya disimpan");
    }
    public function search(Request $request)
{
    $reports=Appointment::where('nama','like','%'.$request->search.'%')->get();
    //return view('admin.patient_list',compact('pesakitData'));
    return view('admin.patient_list',compact('reports'));
}
}
