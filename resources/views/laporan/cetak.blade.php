<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan QC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 40px; }
        .header-laporan { text-align: center; margin-bottom: 30px; }
        .tanda-tangan { margin-top: 50px; text-align: right; margin-right: 50px; }
        
        /* --- AREA INI PENTING --- */
        /* Kode ini membuat elemen dengan class 'no-print' TIDAK IKUT TERCETAK */
        @media print {
            .no-print { display: none !important; }
            /* Memastikan background warna tercetak */
            .bg-success { background-color: #198754 !important; color: white !important; -webkit-print-color-adjust: exact; }
            .bg-danger { background-color: #dc3545 !important; color: white !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body> 

    <div class="no-print mb-5">
        <div class="d-flex justify-content-between">
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                &larr; Kembali / Batal
            </a>

            <button onclick="window.print()" class="btn btn-primary">
                <i class="bx bx-printer"></i> Cetak Sekarang
            </button>
        </div>
        <hr>
    </div>

    <div class="header-laporan">
        <h2>LAPORAN HASIL QUALITY CONTROL</h2>
        <h4>PT. TEXTILE MAJU JAYA</h4>
        <p>Periode: {{ \Carbon\Carbon::parse($tgl_awal)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($tgl_akhir)->format('d F Y') }}</p>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr class="table-secondary">
                <th>No</th>
                <th>Tanggal Uji</th>
                <th>Batch</th>
                <th>Produk</th>
                <th>Shift</th>
                <th>Tenacity</th>
                <th>Elongation</th>
                <th>Fisik</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_laporan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tgl_cek_uji)->format('d/m/Y H:i') }}</td>
                <td>{{ $item->produksi->nomor_produksi }}</td>
                <td>{{ $item->produksi->masterProduk->nama_produk }}</td>
                <td>{{ ucfirst($item->produksi->shift_produksi) }}</td>
                <td>{{ $item->hasil_kekuatan_uji }}</td>
                <td>{{ $item->hasil_mulur_uji }}</td>
                <td>{{ ucfirst($item->cek_fisik_uji) }}</td>
                <td>
                    @if($item->status_akhir_uji == 'lolos')
                        <span class="badge bg-success">PASS</span>
                    @else
                        <span class="badge bg-danger">REJECT</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="tanda-tangan">
        <p>Purwakarta, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>( Manager QC )</strong></p>
    </div>
    
    <script>
        // window.print(); 
    </script>

</body>
</html>