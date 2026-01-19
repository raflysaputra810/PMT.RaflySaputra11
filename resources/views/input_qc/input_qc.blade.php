@extends('master')
@section("title", "Riwayat QC")

@section("content")
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Hasil Pengujian</h5>
        <a href="{{ route('input-qc.create') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus"></i> Input Uji Baru
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Waktu Uji</th>
                    <th>No Batch & Produk</th>
                    <th>Hasil Lab</th>
                    <th>Fisik</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_uji as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tgl_cek_uji)->format('d/m/Y H:i') }}</td>
                    
                    <td>
                        <strong>{{ $item->produksi->nomor_produksi ?? '-' }}</strong><br>
                        <small class="text-muted">{{ $item->produksi->masterProduk->nama_produk ?? '-' }}</small>
                    </td>

                    <td>
                        T: {{ $item->hasil_kekuatan_uji }}<br>
                        E: {{ $item->hasil_mulur_uji }}<br>
                        D: {{ $item->hasil_denier_uji }}
                    </td>

                    <td>{{ ucfirst($item->cek_fisik_uji) }}</td>

                    <td>
                        @if($item->status_akhir_uji == 'lolos')
                            <span class="badge bg-success">PASS</span>
                        @else
                            <span class="badge bg-danger">REJECT</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('input-qc.edit', $item->uji_id) }}" class="btn btn-sm btn-warning"><i class="bx bx-edit-alt"></i></a>
                            <form action="{{ route('input-qc.destroy', $item->uji_id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="bx bx-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection