@extends('master')
@section("title", "Input Hasil Lab")

@section("content")
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Form Input QC Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('input-qc.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="form-label fw-bold">Pilih Batch Produksi</label>
                <select class="form-select" name="produksi_id" required>
                    <option value="">-- Pilih Batch --</option>
                    @foreach($daftar_produksi as $prod)
                        <option value="{{ $prod->produksi_id }}">
                            {{ $prod->nomor_produksi }} - {{ $prod->masterProduk->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </div>

            <hr>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Tenacity (Kekuatan)</label>
                    <input type="number" step="0.01" class="form-control" name="hasil_kekuatan_uji" required />
                </div>
                <div class="col-md-4">
                    <label class="form-label">Elongation (Mulur)</label>
                    <input type="number" step="0.01" class="form-control" name="hasil_mulur_uji" required />
                </div>
                <div class="col-md-4">
                    <label class="form-label">Denier</label>
                    <input type="number" step="0.01" class="form-control" name="hasil_denier_uji" required />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Cek Fisik</label>
                    <select class="form-select" name="cek_fisik_uji" required>
                        <option value="bagus">Bagus</option>
                        <option value="cacat">Cacat</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catatan</label>
                    <input type="text" class="form-control" name="catatan_uji" />
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Simpan & Hitung Status</button>
            <a href="{{ route('input-qc.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</div>
@endsection