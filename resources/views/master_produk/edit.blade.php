@extends('master')

@section("title", "Edit Produk")
@section("judul", "Edit Standar Produk")

@section("content")
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Edit Data: {{ $produk->nama_produk }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('master-produk.update', $produk->produk_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Produk / Jenis Benang</label>
                <input type="text" class="form-control" name="nama_produk" value="{{ $produk->nama_produk }}" required />
            </div>

            <hr class="my-4">

            <h6 class="fw-bold">Standar Tenacity</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Min</label>
                    <input type="number" step="0.01" class="form-control" name="tenacity_min" value="{{ $produk->tenacity_min }}" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max</label>
                    <input type="number" step="0.01" class="form-control" name="tenacity_max" value="{{ $produk->tenacity_max }}" required />
                </div>
            </div>

            <h6 class="fw-bold">Standar Elongation</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Min</label>
                    <input type="number" step="0.01" class="form-control" name="elongation_min" value="{{ $produk->elongation_min }}" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max</label>
                    <input type="number" step="0.01" class="form-control" name="elongation_max" value="{{ $produk->elongation_max }}" required />
                </div>
            </div>

            <h6 class="fw-bold">Standar Denier</h6>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Min</label>
                    <input type="number" step="0.01" class="form-control" name="denier_min" value="{{ $produk->denier_min }}" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Max</label>
                    <input type="number" step="0.01" class="form-control" name="denier_max" value="{{ $produk->denier_max }}" required />
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea class="form-control" name="deskripsi_master" rows="2">{{ $produk->deskripsi_master }}</textarea>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Update Perubahan</button>
                <a href="{{ route('master-produk.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection