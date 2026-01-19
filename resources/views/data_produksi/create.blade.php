@extends('master')
@section("title", "Input Produksi")

@section("content")
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Input Batch Produksi Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('data-produksi.store') }}" method="POST">
            @csrf
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Produksi / Batch / Lot</label>
                    <input type="text" class="form-control" name="nomor_produksi" placeholder="Contoh: LOT-2023-A01" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Produksi</label>
                    <input type="date" class="form-control" name="tgl_produksi" value="{{ date('Y-m-d') }}" required />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Jenis Produk (Benang)</label>
                    <select class="form-select" name="produk_id" required>
                        <option value="">-- Pilih Jenis Produk --</option>
                        @foreach($daftar_produk as $produk)
                            <option value="{{ $produk->produk_id }}">
                                {{ $produk->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Shift Produksi</label>
                    <select class="form-select" name="shift_produksi" required>
                        <option value="">-- Pilih Shift --</option>
                        <option value="pagi">Shift 1 (Pagi)</option>
                        <option value="siang">Shift 2 (Siang)</option>
                        <option value="malam">Shift 3 (Malam)</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('data-produksi.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection