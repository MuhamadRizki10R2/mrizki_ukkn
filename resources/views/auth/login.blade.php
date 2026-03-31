@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">LOGIN PENGADUAN</h3>

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <!-- Tab Login -->
                        <ul class="nav nav-pills nav-fill mb-3" id="pills-tab">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="pill"
                                    data-bs-target="#tab-siswa">Siswa</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-admin">Admin</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Form Siswa -->
                            <div class="tab-pane fade show active" id="tab-siswa">
                                <!-- Cek name="nis" dan name="password" -->
                                <form action="/login" method="POST">
                                    @csrf
                                    <input type="hidden" name="role" value="siswa">

                                    <div class="mb-3">
                                        <label>NIS</label>
                                        <input type="number" name="nis" class="form-control" required>
                                        <!-- name harus 'nis' -->
                                    </div>

                                    <div class="mb-3">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                        <!-- name harus 'password' -->
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">Login Siswa</button>
                                </form>
                            </div>

                            <!-- Form Admin -->
                            <div class="tab-pane fade" id="tab-admin">
                                <form action="/login" method="POST">
                                    @csrf
                                    <input type="hidden" name="role" value="admin">
                                    <div class="mb-3">
                                        <label>Username</label>
                                        <input type="text" name="username" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-danger w-100">Login Admin</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
