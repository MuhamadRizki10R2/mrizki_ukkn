<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Kategori;

class AdminController extends Controller
{
    public function index(Request $request) {
        // Ambil semua kategori untuk menu filter
        $kategoris = Kategori::all();

        // Ambil semua laporan + hubungkan dengan Siswa, Kategori, dan Status
        $query = InputAspirasi::with(['siswa', 'kategori', 'aspirasi']);

        // Fitur Filter Tanggal (Jika ada input tanggal)
        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Fitur Filter Kategori (Jika ada pilihan kategori)
        if ($request->id_kategori) {
            $query->where('id_kategori', $request->id_kategori);
        }

        $aspirasi = $query->orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('aspirasi', 'kategoris'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'status' => 'required',
            'feedback' => 'required',
        ]);

        // Update status dan feedback di tabel aspirasis
        Aspirasi::where('id_pelaporan', $id)->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil direspon!');
    }

    public function destroy($id) {
        // Hapus laporan (CRUD: Delete)
        $laporan = InputAspirasi::findOrFail($id);

        // Hapus fotonya juga di folder public/pengaduan
        if($laporan->foto) {
            unlink(public_path('pengaduan/'.$laporan->foto));
        }

        $laporan->delete();
        return redirect()->back()->with('success', 'Laporan berhasil dihapus!');
    }
}
