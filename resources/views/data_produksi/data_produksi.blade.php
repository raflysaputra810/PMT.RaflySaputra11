@extends('master')
@section("title", "Data Produksi Harian")

@section("content")
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Batch Produksi</h5>
        <a href="{{ route('data-produksi.create') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus"></i> Input Batch Baru
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Tgl Produksi</th>
                    <th>No. Batch / Lot</th>
                    <th>Jenis Produk</th>
                    <th>Shift</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_produksi as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tgl_produksi)->format('d M Y') }}</td>
                    
                    <td><strong>{{ $item->nomor_produksi }}</strong></td>
                    
                    <td>
                        <span class="badge bg-label-info">
                            {{ $item->masterProduk->nama_produk ?? 'Produk Dihapus' }}
                        </span>
                    </td>
                    
                    <td>{{ ucfirst($item->shift_produksi) }}</td>

                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('data-produksi.edit', $item->produksi_id) }}" class="btn btn-sm btn-warning">
                                <i class="bx bx-edit-alt"></i>
                            </a>

                            <form action="{{ route('data-produksi.destroy', $item->produksi_id) }}" method="POST" onsubmit="return confirm('Hapus data produksi ini? Data QC terkait mungkin ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Belum ada data produksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection