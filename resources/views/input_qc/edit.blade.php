@extends('master')
@section("title", "Edit Hasil Lab")

@section("content")
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Edit Data QC</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('input-qc.update', $hasil_uji->uji_id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="form-label fw-bold">Batch Produksi</label>
                <select class="form-select" name="produksi_id" required>
                    <option value="">-- Pilih Batch --</option>
                    @foreach($daftar_produksi as $prod)
                        <option value="{{ $prod->produksi_id }}" {{ $hasil_uji->produksi_id == $prod->produksi_id ? 'selected' : '' }}>
                            {{ $prod->nomor_produksi }} - {{ $prod->masterProduk->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </div>

            <hr>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Tenacity</label>
                    <input type="number" step="0.01" class="form-control" name="hasil_kekuatan_uji" value="{{ $hasil_uji->hasil_kekuatan_uji }}" required />
                </div>
                <div class="col-md-4">
                    <label class="form-label">Elongation</label>
                    <input type="number" step="0.01" class="form-control" name="hasil_mulur_uji" value="{{ $hasil_uji->hasil_mulur_uji }}" required />
                </div>
                <div class="col-md-4">
                    <label class="form-label">Denier</label>
                    <input type="number" step="0.01" class="form-control" name="hasil_denier_uji" value="{{ $hasil_uji->hasil_denier_uji }}" required />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Cek Fisik</label>
                    <select class="form-select" name="cek_fisik_uji" required>
                        <option value="bagus" {{ $hasil_uji->cek_fisik_uji == 'bagus' ? 'selected' : '' }}>Bagus</option>
                        <option value="cacat" {{ $hasil_uji->cek_fisik_uji == 'cacat' ? 'selected' : '' }}>Cacat</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Catatan</label>
                    <input type="text" class="form-control" name="catatan_uji" value="{{ $hasil_uji->catatan_uji }}" />
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100">Update & Hitung Ulang</button>
            <a href="{{ route('input-qc.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</div>
@endsection