<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produksi;
use App\Models\MasterProduk; // Penting buat dropdown pilihan benang

class DataProduksiController extends Controller
{
    // 1. TAMPILKAN DATA
    public function index()
    {
        // Ambil data produksi + nama benangnya (relasi)
        $data_produksi = Produksi::with('masterProduk')
                            ->orderBy('tgl_produksi', 'desc')
                            ->get();

        return view('data_produksi.data_produksi', compact('data_produksi'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        // Ambil daftar benang buat dipilih di form
        $daftar_produk = MasterProduk::orderBy('nama_produk', 'asc')->get();
        
        return view('data_produksi.create', compact('daftar_produk'));
    }

    // 3. SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nomor_produksi' => 'required|string|max:50',
            'produk_id'      => 'required|exists:tbl_master_produk,produk_id',
            'tgl_produksi'   => 'required|date',
            'shift_produksi' => 'required|string',
        ]);

        Produksi::create($request->all());

        return redirect()->route('data-produksi.index')
                         ->with('success', 'Batch produksi berhasil dibuat!');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        $produksi = Produksi::findOrFail($id);
        $daftar_produk = MasterProduk::orderBy('nama_produk', 'asc')->get();

        return view('data_produksi.edit', compact('produksi', 'daftar_produk'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_produksi' => 'required|string|max:50',
            'produk_id'      => 'required|exists:tbl_master_produk,produk_id',
            'tgl_produksi'   => 'required|date',
            'shift_produksi' => 'required|string',
        ]);

        $produksi = Produksi::findOrFail($id);
        $produksi->update($request->all());

        return redirect()->route('data-produksi.index')
                         ->with('success', 'Data produksi berhasil diperbarui!');
    }

    // 6. HAPUS DATA
    public function destroy($id)
    {
        $produksi = Produksi::findOrFail($id);
        $produksi->delete();

        return redirect()->route('data-produksi.index')
                         ->with('success', 'Data produksi dihapus!');
    }
}