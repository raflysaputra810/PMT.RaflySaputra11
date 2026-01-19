@extends('master')

@section("title", "Data Master Produk")
@section("judul", "Kelola Standar Produk")

@section("content")
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Jenis Benang & Standar QC</h5>
        <a href="{{ route('master-produk.create') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus"></i> Tambah Produk Baru
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Tenacity (Kekuatan)</th>
                    <th>Elongation (Mulur)</th>
                    <th>Denier</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_produk as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    
                    <td><strong>{{ $item->nama_produk }}</strong></td>

                    <td>{{ $item->tenacity_min }} - {{ $item->tenacity_max }}</td>
                    <td>{{ $item->elongation_min }} - {{ $item->elongation_max }}</td>
                    <td>{{ $item->denier_min }} - {{ $item->denier_max }}</td>

                    <td>
                        <div class="d-flex gap-2"> <a href="{{ route('master-produk.edit', $item->produk_id) }}" class="btn btn-sm btn-warning">
                                <i class="bx bx-edit-alt"></i>
                            </a>

                            <form action="{{ route('master-produk.destroy', $item->produk_id) }}" method="POST" onsubmit="return confirm('Hapus data produk ini?')" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection