@extends('master')
@section("title", "Tambah User Baru")

@section("content")
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Registrasi Karyawan Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="nama_user" required placeholder="Misal: Budi Santoso" />
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Username (Login)</label>
                    <input type="text" class="form-control" name="username" required placeholder="budi123" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required placeholder="******" />
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jabatan (Role)</label>
                <select class="form-select" name="role_user" required>
                    <option value="admin">Admin (Akses Penuh)</option>
                    <option value="staff">Staff QC (Input & Laporan)</option>
                    <option value="operator">Operator (Input Batch)</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection