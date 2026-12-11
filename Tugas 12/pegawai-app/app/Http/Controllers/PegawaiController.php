<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // Halaman utama: ambil semua data pegawai, kirim ke view 'home'
    public function index()
    {
        $employees = Pegawai::all(); // SELECT * FROM pegawais
        return view('home', ['employees' => $employees]);
    }

    // Tampilkan halaman form tambah pegawai
    public function createView()
    {
        return view('tambah');
    }

    // Simpan data dari form ke database
    public function create(Request $request)
    {
        // Validasi: kalau gagal, otomatis balik ke form + membawa pesan error
        $data = $request->validate([
            'nama'   => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji'   => 'required|integer|min:0',
        ]);

        Pegawai::create($data); // aman karena sudah ada $fillable di model

        // Kembali ke home sambil mengirim pesan sukses
        return redirect('/')->with('status', 'Data berhasil ditambahkan');
    }
}