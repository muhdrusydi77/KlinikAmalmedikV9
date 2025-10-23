<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\StatusKehadiran;
use PDF;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Fungsi untuk memaparkan laporan dalam bentuk HTML
    public function index(Request $request)
    {
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        // Inisialisasi variabel untuk penomoran
        $bil = 1;

        // Query data dengan filter bulan dan tahun
        $query = StatusKehadiran::query();

        if ($bulan) {
            $query->whereMonth('tarikh', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tarikh', $tahun);
        }

        // Mendapatkan data laporan
        $reports = $query->orderBy('created_at', 'asc')->get();

        // Kembalikan data ke view
        return view('admin.reports', compact('reports', 'bulan', 'tahun', 'bil'));
    }

    // Fungsi untuk menjana PDF
   // Fungsi untuk menjana PDF
   public function generatePDF(Request $request)
   {
       $bulan = $request->input('bulan');
       $tahun = $request->input('tahun');


       $query = StatusKehadiran::query();

       if ($bulan) {
           $query->whereMonth('tarikh', $bulan);
       }

       if ($tahun) {
           $query->whereYear('tarikh', $tahun);
       }

       $reports = $query->orderBy('created_at', 'desc')->get();

       $logoUrl = public_path('images/logo.jpg');
       $tick = public_path('images/tick.jpg');
       $cross = public_path('images/cross.jpg');

       $pdf = PDF::loadView('admin.pdf', compact('reports','logoUrl','tick','cross'))->setPaper('a4', 'portrait');

       $bulanNama = $bulan ? date('F', mktime(0, 0, 0, $bulan, 1)) : 'SemuaBulan';
       $tahunNama = $tahun ? $tahun : 'SemuaTahun';

       return $pdf->download("laporan_kehadiran_{$bulanNama}_{$tahunNama}.pdf");
   }


    // Fungsi untuk memaparkan senarai laporan kehadiran
    public function papar()
    {
        $tomorrow = Carbon::tomorrow()->format('Y-m-d');

        // Ambil semua laporan yang mempunyai tarikh esok
        $reports = Appointment::whereDate('tarikh', $tomorrow)->get();

        return view('admin.patient_list', compact('reports'));
    }

    // Fungsi untuk memadam semua rekod
    public function deleteAll()
    {
        StatusKehadiran::truncate();

        return redirect()->route('admin.reports')->with('success', 'Semua rekod telah dipadam.');
    }

    // Fungsi untuk memadam rekod berdasarkan ID
    public function destroy($id)
    {
        $report = StatusKehadiran::findOrFail($id);
        $report->delete();

        return redirect()->route('admin.reports')->with('success', 'Rekod telah dipadam.');
    }

    // Fungsi untuk tapis laporan berdasarkan bulan dan tahun
    public function filterReports(Request $request)
    {
        $bil = 1;

        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $query = StatusKehadiran::query();

        if ($bulan) {
            $query->whereMonth('tarikh', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tarikh', $tahun);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        // Hitung jumlah temujanji dan tidak membuat temujanji
        $totalAppointments = $reports->count();
        $totalNoAppointments = StatusKehadiran::count() - $totalAppointments;

        return view('admin.reports', compact('reports', 'bil', 'bulan', 'tahun', 'totalAppointments', 'totalNoAppointments'));
    }


 public function search(Request $request)
{
    $reports=StatusKehadiran::where('nama','like','%'.$request->search.'%')->get();
    //return view('admin.patient_list',compact('pesakitData'));
    return view('admin.reports',compact('reports'));
}
}
