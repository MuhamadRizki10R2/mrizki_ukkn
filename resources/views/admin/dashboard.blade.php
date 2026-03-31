@extends('layouts.app')

@section('content')
<nav class="navbar navbar-dark bg-danger shadow mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Admin - Panel Pengaduan</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Semua Aspirasi Siswa</h5>
        </div>
        <div class="card-body">
            <!-- FITUR FILTER -->
            <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-3">
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
                </div>
                <div class="col-md-3">
                    <select name="id_kategori" class="form-select form-select-sm">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id_kategori }}" {{ request('id_kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->ket_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm w-100">Reset</a>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif

            <!-- TABEL DATA -->
            <div class="table-responsive">
                <table class="table table-bordered table-sm table-hover text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Tgl</th>
                            <th>NIS</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aspirasi as $a)
                        <tr>
                            <td class="small">{{ $a->created_at->format('d/m/y') }}</td>
                            <td class="small">{{ $a->nis }}</td>
                            <td class="small">{{ $a->kategori->ket_kategori }}</td>
                            <td class="small">{{ $a->lokasi }}</td>
                            <td class="small text-start">{{ $a->ket }}</td>
                            <td>
                                @if($a->foto)
                                    <img src="{{ asset('pengaduan/'.$a->foto) }}" width="60" class="img-thumbnail">
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($a->aspirasi->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($a->aspirasi->status == 'Proses')
                                    <span class="badge bg-info text-dark">Proses</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <!-- Tombol Respon -->
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalRespon{{ $a->id_pelaporan }}">Respon</button>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.aspirasi.delete', $a->id_pelaporan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus laporan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>

                                <!-- MODAL RESPON -->
                                <div class="modal fade" id="modalRespon{{ $a->id_pelaporan }}" tabindex="-1">
                                    <div class="modal-dialog text-start">
                                        <form action="{{ route('admin.aspirasi.update', $a->id_pelaporan) }}" method="POST">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Tanggapi Laporan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Ubah Status</label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="Menunggu" {{ $a->aspirasi->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                            <option value="Proses" {{ $a->aspirasi->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                                            <option value="Selesai" {{ $a->aspirasi->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tulis Feedback (Tanggapan)</label>
                                                        <textarea name="feedback" class="form-control" rows="4" required>{{ $a->aspirasi->feedback }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
