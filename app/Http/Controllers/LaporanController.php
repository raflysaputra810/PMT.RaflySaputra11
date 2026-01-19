<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilUji;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // 1. TAMPILKAN HALAMAN FILTER
    public function index(Request $request)
    {
        // Default tanggal: Awal bulan s/d Hari ini
        $tgl_awal  = $request->tgl_awal ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $tgl_akhir = $request->tgl_akhir ?? Carbon::now()->format('Y-m-d');

        // Query Data berdasarkan rentang tanggal
        $data_laporan = HasilUji::with(['produksi.masterProduk'])
            ->whereDate('tgl_cek_uji', '>=', $tgl_awal)
            ->whereDate('tgl_cek_uji', '<=', $tgl_akhir)
            ->orderBy('tgl_cek_uji', 'asc')
            ->get();

        return view('laporan.laporan', compact('data_laporan', 'tgl_awal', 'tgl_akhir'));
    }

    // 2. FORMAT CETAK (PRINT FRIENDLY)
    public function cetak(Request $request)
    {
        $tgl_awal  = $request->tgl_awal;
        $tgl_akhir = $request->tgl_akhir;

        $data_laporan = HasilUji::with(['produksi.masterProduk'])
            ->whereDate('tgl_cek_uji', '>=', $tgl_awal)
            ->whereDate('tgl_cek_uji', '<=', $tgl_akhir)
            ->orderBy('tgl_cek_uji', 'asc')
            ->get();

        return view('laporan.cetak', compact('data_laporan', 'tgl_awal', 'tgl_akhir'));
    }
}