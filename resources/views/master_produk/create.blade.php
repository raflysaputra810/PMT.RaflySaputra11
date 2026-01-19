@extends('master')

@section("title", "Tambah Produk Baru")
@section("judul", "Input Standar Produk")

@section("content")
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Form Standar Kualitas Benang</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('master-produk.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Produk / Jenis Benang</label>
                <input type="text" class="form-control" name="nama_produk" placeholder="Contoh: DTY 150/48 SD" required />
            </div>

            <hr class="my-4">

            <h6 class="fw-bold">Standar Tenacity (Kekuatan)</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Min</label>
                    <input type="number" step="0.01" class="form-control" name="tenacity_min" placeholder="0.00" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max</label>
                    <input type="number" step="0.01" class="form-control" name="tenacity_max" placeholder="0.00" required />
                </div>
            </div>

            <h6 class="fw-bold">Standar Elongation (Mulur)</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Min</label>
                    <input type="number" step="0.01" class="form-control" name="elongation_min" placeholder="0.00" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max</label>
                    <input type="number" step="0.01" class="form-control" name="elongation_max" placeholder="0.00" required />
                </div>
            </div>

            <h6 class="fw-bold">Standar Denier</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Min</label>
                    <input type="number" step="0.01" class="form-control" name="denier_min" placeholder="0.00" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max</label>
                    <input type="number" step="0.01" class="form-control" name="denier_max" placeholder="0.00" required />
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan / Deskripsi (Opsional)</label>
                <textarea class="form-control" name="deskripsi_master" rows="2"></textarea>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Simpan Data</button>
                <a href="{{ route('master-produk.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection