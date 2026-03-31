@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-dark bg-primary shadow mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Siswa - Pengaduan Sarana Sekolah</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <!-- FORM INPUT -->
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white font-weight-bold">Kirim Aspirasi</div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success small">{{ session('success') }}</div>
                        @endif

                        <!-- Pastikan tanda kutip dan titiknya benar -->
                        <form action="{{ route('siswa.aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3 small">
                                <label class="form-label">Kategori</label>
                                <select name="id_kategori" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    @foreach ($kategoris as $k)
                                        <option value="{{ $k->id_kategori }}">{{ $k->ket_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 small">
                                <label class="form-label">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab RPL"
                                    required>
                            </div>
                            <div class="mb-3 small">
                                <label class="form-label">Keterangan</label>
                                <textarea name="ket" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3 small">
                                <label class="form-label">Foto Bukti</label>
                                <input type="file" name="foto" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100">Kirim Laporan</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- TABEL HISTORI -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white font-weight-bold">Histori Aspirasi Saya</div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tgl</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Foto</th>
                                    <th>Feedback Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($histori as $h)
                                    <tr>
                                        <td class="small">{{ $h->created_at->format('d/m/y') }}</td>
                                        <td class="small">{{ $h->kategori->ket_kategori }}</td>
                                        <td>
                                            @if ($h->aspirasi->status == 'Menunggu')
                                                <span class="badge bg-warning text-dark small">Menunggu</span>
                                            @elseif($h->aspirasi->status == 'Proses')
                                                <span class="badge bg-info text-dark small">Proses</span>
                                            @else
                                                <span class="badge bg-success small">Selesai</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($h->foto)
                                                <img src="{{ asset('pengaduan/' . $h->foto) }}" width="50"
                                                    class="img-thumbnail">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="small text-muted italic">
                                            {{ $h->aspirasi->feedback ?? 'Belum ada respon' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center p-3 small text-muted">Belum ada laporan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
