<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HasilUji;
use App\Models\Produksi;
use Carbon\Carbon;

class InputQcController extends Controller
{
    // 1. HALAMAN UTAMA (LIST DATA)
    public function index()
    {
        $data_uji = HasilUji::with(['produksi.masterProduk'])
                    ->orderBy('tgl_cek_uji', 'desc')
                    ->get();

        return view('input_qc.input_qc', compact('data_uji'));
    }

    // 2. HALAMAN FORM TAMBAH
    public function create()
    {
        // Ambil data batch produksi untuk dropdown
        $daftar_produksi = Produksi::with('masterProduk')
                            ->orderBy('tgl_produksi', 'desc')
                            ->get();

        return view('input_qc.create', compact('daftar_produksi'));
    }

    // 3. PROSES SIMPAN (HITUNG OTOMATIS)
    public function store(Request $request)
    {
        $request->validate([
            'produksi_id'        => 'required|exists:tbl_produksi,produksi_id',
            'hasil_kekuatan_uji' => 'required|numeric',
            'hasil_mulur_uji'    => 'required|numeric',
            'hasil_denier_uji'   => 'required|numeric',
            'cek_fisik_uji'      => 'required|in:bagus,cacat', // Sesuai ENUM DB
            'catatan_uji'        => 'nullable|string',
        ]);

        // Hitung Status Lolos/Gagal
        $status = $this->hitungStatus($request);

        HasilUji::create([
            'produksi_id'        => $request->produksi_id,
            'user_id'            => 1, // Default Admin (Hardcode dulu)
            'tgl_cek_uji'        => Carbon::now(),
            'hasil_kekuatan_uji' => $request->hasil_kekuatan_uji,
            'hasil_mulur_uji'    => $request->hasil_mulur_uji,
            'hasil_denier_uji'   => $request->hasil_denier_uji,
            'cek_fisik_uji'      => $request->cek_fisik_uji,
            'status_akhir_uji'   => $status,
            'catatan_uji'        => $request->catatan_uji ?? '-',
        ]);

        return redirect()->route('input-qc.index')
            ->with('success', 'Data QC berhasil disimpan! Status: ' . strtoupper($status));
    }

    // 4. HALAMAN FORM EDIT
    public function edit($id)
    {
        $hasil_uji = HasilUji::findOrFail($id);
        $daftar_produksi = Produksi::with('masterProduk')->orderBy('tgl_produksi', 'desc')->get();

        return view('input_qc.edit', compact('hasil_uji', 'daftar_produksi'));
    }

    // 5. PROSES UPDATE (HITUNG ULANG)
    public function update(Request $request, $id)
    {
        $request->validate([
            'produksi_id'        => 'required|exists:tbl_produksi,produksi_id',
            'hasil_kekuatan_uji' => 'required|numeric',
            'hasil_mulur_uji'    => 'required|numeric',
            'hasil_denier_uji'   => 'required|numeric',
            'cek_fisik_uji'      => 'required|in:bagus,cacat',
            'catatan_uji'        => 'nullable|string',
        ]);

        // Hitung Status Ulang
        $status = $this->hitungStatus($request);

        $hasil_uji = HasilUji::findOrFail($id);
        $hasil_uji->update([
            'produksi_id'        => $request->produksi_id,
            'hasil_kekuatan_uji' => $request->hasil_kekuatan_uji,
            'hasil_mulur_uji'    => $request->hasil_mulur_uji,
            'hasil_denier_uji'   => $request->hasil_denier_uji,
            'cek_fisik_uji'      => $request->cek_fisik_uji,
            'status_akhir_uji'   => $status,
            'catatan_uji'        => $request->catatan_uji ?? '-',
        ]);

        return redirect()->route('input-qc.index')
            ->with('success', 'Data QC diperbarui! Status Baru: ' . strtoupper($status));
    }

    // 6. PROSES HAPUS
    public function destroy($id)
    {
        $hasil_uji = HasilUji::findOrFail($id);
        $hasil_uji->delete();
        return redirect()->route('input-qc.index')->with('success', 'Data QC dihapus.');
    }

    // --- FUNGSI BANTUAN HITUNG STATUS ---
    private function hitungStatus($request)
    {
        $produksi = Produksi::with('masterProduk')->findOrFail($request->produksi_id);
        $standar  = $produksi->masterProduk;
        
        // Default Lolos
        $status = 'lolos';

        // Cek Fisik
        if ($request->cek_fisik_uji == 'cacat') $status = 'gagal';
        
        // Cek Tenacity
        if ($request->hasil_kekuatan_uji < $standar->tenacity_min || $request->hasil_kekuatan_uji > $standar->tenacity_max) $status = 'gagal';
        
        // Cek Elongation
        if ($request->hasil_mulur_uji < $standar->elongation_min || $request->hasil_mulur_uji > $standar->elongation_max) $status = 'gagal';
        
        // Cek Denier
        if ($request->hasil_denier_uji < $standar->denier_min || $request->hasil_denier_uji > $standar->denier_max) $status = 'gagal';

        return $status;
    }
}