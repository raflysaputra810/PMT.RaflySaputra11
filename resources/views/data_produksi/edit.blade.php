@extends('master')
@section("title", "Edit Produksi")

@section("content")
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Edit Data Produksi</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('data-produksi.update', $produksi->produksi_id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Produksi</label>
                    <input type="text" class="form-control" name="nomor_produksi" value="{{ $produksi->nomor_produksi }}" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Produksi</label>
                    <input type="date" class="form-control" name="tgl_produksi" value="{{ \Carbon\Carbon::parse($produksi->tgl_produksi)->format('Y-m-d') }}" required />
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Jenis Produk</label>
                    <select class="form-select" name="produk_id" required>
                        <option value="">-- Pilih Jenis Produk --</option>
                        @foreach($daftar_produk as $produk)
                            <option value="{{ $produk->produk_id }}" {{ $produksi->produk_id == $produk->produk_id ? 'selected' : '' }}>
                                {{ $produk->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>
                    <div class="col-md-6">
                        <label class="form-label">Shift Produksi</label>
                        <select class="form-select" name="shift_produksi" required>
                            <option value="">-- Pilih Shift --</option>
                            <option value="pagi" {{ $produksi->shift_produksi == 'pagi' ? 'selected' : '' }}>Shift 1 (Pagi)</option>
                            <option value="siang" {{ $produksi->shift_produksi == 'siang' ? 'selected' : '' }}>Shift 2 (Siang)</option>
                            <option value="malam" {{ $produksi->shift_produksi == 'malam' ? 'selected' : '' }}>Shift 3 (Malam)</option>
                        </select>
                    </div>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ route('data-produksi.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection