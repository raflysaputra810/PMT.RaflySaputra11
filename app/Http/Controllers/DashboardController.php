<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\HasilUji; // Panggil Model Hasil Uji

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Tanggal Hari Ini
        $today = Carbon::today();

        // 2. HITUNG STATISTIK HARI INI
        // Total Batch yang dicek hari ini
        $total_hari_ini = HasilUji::whereDate('tgl_cek_uji', $today)->count();

        // Total yang Lolos (PASS)
        $total_lolos = HasilUji::whereDate('tgl_cek_uji', $today)
                        ->where('status_akhir_uji', 'lolos')
                        ->count();

        // Total yang Gagal (REJECT)
        $total_gagal = HasilUji::whereDate('tgl_cek_uji', $today)
                        ->where('status_akhir_uji', 'gagal')
                        ->count();

        // 3. AMBIL 5 RIWAYAT TERAKHIR
        // Kita gunakan 'with' untuk mengambil data relasi (Produksi & Master Produk)
        // supaya tidak perlu query berulang-ulang di View.
        $riwayat = HasilUji::with(['produksi.masterProduk'])
                    ->orderBy('tgl_cek_uji', 'desc')
                    ->take(5)
                    ->get();

        // 4. KIRIM DATA KE VIEW
        return view('dashboard.dashboard', compact(
            'total_hari_ini',
            'total_lolos',
            'total_gagal',
            'riwayat'
        ));
    }
}