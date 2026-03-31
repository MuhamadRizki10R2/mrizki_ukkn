<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\InputAspirasi;
use App\Models\Aspirasi; // <--- PASTIKAN BARIS INI ADA
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function index() {
        $kategoris = Kategori::all();

        // Ambil data milik siswa yang login + hubungkan dengan tabel status (aspirasi)
        $histori = InputAspirasi::with(['kategori', 'aspirasi'])
                    ->where('nis', Auth::guard('siswa')->user()->nis)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('siswa.dashboard', compact('kategoris', 'histori'));
    }

    public function store(Request $request) {
        // 1. Validasi
        $request->validate([
            'id_kategori' => 'required',
            'lokasi' => 'required|max:50',
            'ket' => 'required|max:50',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Upload Foto
        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('pengaduan'), $namaFoto);
        }

        // 3. Simpan ke tabel input_aspirasis
        $input = InputAspirasi::create([
            'nis' => Auth::guard('siswa')->user()->nis,
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'foto' => $namaFoto,
        ]);

        // 4. PENTING: Buat status otomatis di tabel aspirasis
        // Jika ini tidak ada, tabel di dashboard akan kosong/error
        Aspirasi::create([
            'id_pelaporan' => $input->id_pelaporan,
            'status' => 'Menunggu',
            'feedback' => null
        ]);

        return redirect()->back()->with('success', 'Aspirasi berhasil dikirim!');
    }
}
