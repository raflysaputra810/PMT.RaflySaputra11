@extends('master')
@section("title", "Laporan QC")

@section("content")
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Filter Laporan Hasil Uji</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" class="form-control" name="tgl_awal" value="{{ $tgl_awal }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" name="tgl_akhir" value="{{ $tgl_akhir }}">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bx bx-filter"></i> Tampilkan</button>
                
                <a href="{{ route('laporan.cetak', ['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir]) }}" 
                   target="_blank" 
                   class="btn btn-secondary">
                   <i class="bx bx-printer"></i> Cetak / PDF
                </a>
            </div>
        </form>

        <hr>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>No Batch</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_laporan as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item->tgl_cek_uji)->format('d/m/Y') }}</td>
                        <td>{{ $item->produksi->nomor_produksi }}</td>
                        <td>{{ $item->produksi->masterProduk->nama_produk }}</td>
                        <td>
                            @if($item->status_akhir_uji == 'lolos')
                                <span class="badge bg-success">PASS</span>
                            @else
                                <span class="badge bg-danger">REJECT</span>
                            @endif
                        </td>
                        <td>Admin</td> </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection