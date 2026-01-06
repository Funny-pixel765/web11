<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Mengambil data dari session 'mahasiswa' 
        $mahasiswa = session()->get('mahasiswa', []);
        return view('daftar_mahasiswa', compact('mahasiswa'));
    }

    public function create()
    {
        return view('form_mahasiswa');
    }

    public function store(Request $request)
    {
        // Validasi sesuai instruksi modul 
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|numeric|digits:12',
            'nilai_web' => 'required|numeric|between:0,100',
            'nilai_mobile' => 'required|numeric|between:0,100',
            'nilai_proyek' => 'required|numeric|between:0,100',
        ]);

        // Simpan data ke session array 
        $newData = [
            'nama' => $request->nama,
            'nim' => $request->nim,
            'nilai' => [
                'Pemrograman Web' => $request->nilai_web,
                'Pemrograman Perangkat Bergerak' => $request->nilai_mobile,
                'Manajemen Proyek' => $request->nilai_proyek,
            ]
        ];

        session()->push('mahasiswa', $newData);

        return redirect()->route('mahasiswa.index');
    }
}