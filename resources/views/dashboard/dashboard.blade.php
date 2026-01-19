@extends('master')

@section("title", "Dashboard QC")
@section("judul", "Dashboard Sistem QC")

@section("content")
<div class="row">
    <div class="col-lg-8 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Halo, Petugas QC! 🎉</h5>
                        <p class="mb-4">
                            Hari ini Anda telah memproses <span class="fw-bold">{{ $total_hari_ini }}</span> batch produksi.
                            Tetap teliti dan jaga kualitas produk!
                        </p>
                        <a href="{{ url('input-qc') }}" class="btn btn-sm btn-outline-primary">Input QC Baru</a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" 
                             height="140" 
                             alt="View Badge User" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-4 order-1">
        <div class="row">
            
            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-calendar"></i></span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Batch</span>
                        <h3 class="card-title mb-2">{{ $total_hari_ini }}</h3>
                        <small class="text-success fw-semibold">Hari Ini</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle"></i></span>
                            </div>
                        </div>
                        <span>Lolos (PASS)</span>
                        <h3 class="card-title text-nowrap mb-1">{{ $total_lolos }}</h3>
                        <small class="text-success fw-semibold">Good</small>
                    </div>
                </div>
            </div>

            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold d-block mb-1">Gagal (REJECT)</span>
                                <h3 class="card-title mb-2">{{ $total_gagal }}</h3>
                            </div>
                            <div class="avatar flex-shrink-0">
                                <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-x-circle"></i></span>
                            </div>
                        </div>
                        <small class="text-danger fw-semibold">Perlu Tindakan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-lg-12 order-2 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">5 Riwayat Pengecekan Terakhir</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tgl Cek</th>
                                <th>No Batch</th>
                                <th>Jenis Benang</th>
                                <th>Tenacity</th>
                                <th>Elongation</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tgl_cek_uji)->format('d M Y H:i') }}</td>
                                
                                <td><strong>{{ $item->produksi->nomor_produksi ?? '-' }}</strong></td>
                                
                                <td>{{ $item->produksi->masterProduk->nama_produk ?? '-' }}</td>
                                
                                <td>{{ $item->hasil_kekuatan_uji }}</td>
                                <td>{{ $item->hasil_mulur_uji }}</td>
                                
                                <td>
                                    @if($item->status_akhir_uji == 'lolos')
                                        <span class="badge bg-label-success me-1">PASS</span>
                                    @else
                                        <span class="badge bg-label-danger me-1">REJECT</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data pengujian hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection