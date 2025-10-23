<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class DoctorController extends Controller
{
    public function index()
    {

        $doctors = [

            ['name' => 'Nur Khalilah Ahmad Zaki', 'specialization' => 'Medical Doctor at Poliklinik Amalmedik Melawati', 'image' => 'doc2.jpg'],
            ['name' => 'Wan Muhammad Ali Wan Jalaludin', 'specialization' => 'Medical Doctor at Ministry Of Health, Malaysia (KKM)', 'image' => 'doc1.jpg'],
            ['name' => 'Dr. Rusnajwa', 'specialization' => 'Medical Doctor at Poliklinik Amalmedik Melawati', 'image' => 'doc3.jpg'],
        ];

        return view('halaman.doctor', compact('doctors'));
    }
}


