<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PenggunaController extends Controller
{

    public function index()
    {
        $userProfile = auth()->user(); // Ambil pengguna yang sedang login
        if ($userProfile->no_kad_pengenalan) {
            $userProfile->umur = $this->kiraUmurDariNoKP($userProfile->no_kad_pengenalan);
        }
        return view('pengguna.index', compact('userProfile'));
    }


    public function edit(Request $request)
    {
        $no_kad_pengenalan = $request->get('no_kad_pengenalan'); // Ambil No K/P dari request
        $field = $request->get('field'); // Ambil field yang akan diedit

        // Cari pengguna berdasarkan No K/P
        $userProfile = User::where('no_kad_pengenalan', $no_kad_pengenalan)->first();

        if (!$userProfile) {
            return redirect()->route('pengguna.index')->with('error', 'Pengguna tidak ditemukan.');
        }

        // Pastikan field yang diminta adalah salah satu field yang valid
        $validFields = ['name', 'no_kad_pengenalan', 'no_telefon', 'umur', 'jantina', 'alamat', 'status_perkahwinan', 'warganegara', 'bangsa', 'email'];
        if (!in_array($field, $validFields)) {
            return redirect()->route('pengguna.index')->with('error', 'Field tidak valid.');
        }
        $validStatus = ['Bujang', 'Berkahwin', 'Duda', 'Janda'];
        return view('pengguna.edit', compact('userProfile', 'field', 'validStatus'));

        // Kirimkan data pengguna dan field ke view
        //return view('pengguna.edit', compact('userProfile', 'field'));
    }
    public function kiraUmurDariNoKP($no_kp)
    {
        $tahunLahir = substr($no_kp, 0, 2);
        $tahunSemasa = date('Y');
        $tahunDuaDigit = date('y');

        $tahunLahirPenuh = ($tahunLahir > $tahunDuaDigit) ? (1900 + $tahunLahir) : (2000 + $tahunLahir);

        return $tahunSemasa - $tahunLahirPenuh;
    }

    /**
     * Memperbarui data pengguna berdasarkan No K/P dan field tertentu.
     */
    public function update(Request $request, $no_kad_pengenalan)
    {
        // Cari pengguna berdasarkan No_kad_pengenalan
        $user = User::where('no_kad_pengenalan', $no_kad_pengenalan)->first();

        if (!$user) {
            return redirect()->route('pengguna.index')->with('error', 'Pengguna tidak ditemukan.');
        }

        $field = $request->get('field'); // Field yang akan diperbarui



        // Daftar field yang diizinkan untuk diperbarui
        $validFields = [
            'name' => ['required', 'string', 'max:255'],
            'no_kad_pengenalan' => ['required', 'string', 'max:12', 'unique:users'],
            'umur' => ['required', 'integer','min:1','max:120'],
            'no_telefon' => ['required', 'string', 'max:15'],
            'jantina' => ['required','in:Lelaki,Perempuan'],
            'alamat' => ['required', 'string', 'max:500'],
            'status_perkahwinan' => ['required', 'in:Bujang,Berkahwin,Duda,Janda'],
            'warganegara' => ['required', 'string', 'max:100','in:warganegara,bukanwarganegara'],
            'bangsa' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],

        ];

        // Validasi field
        if (!array_key_exists($field, $validFields)) {
            return redirect()->route('pengguna.index')->with('error', 'Field tidak valid.');
        }

        // Validasi input sesuai dengan field yang dipilih
        $request->validate([
            $field => $validFields[$field],
        ]);

        // Perbarui data pengguna
        $user->$field = $request->get($field);
        $user->save();

        return redirect()->route('pengguna.index')->with('success', ucfirst($field) . ' berhasil diperbarui.');
    }
}
