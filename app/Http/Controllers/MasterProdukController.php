<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterProduk;

class MasterProdukController extends Controller
{
    // 1. TAMPILKAN DATA
    public function index()
    {
        // Mengurutkan berdasarkan 'nama_produk' A-Z
        $data_produk = MasterProduk::orderBy('nama_produk', 'asc')->get();
        
        return view('master_produk.master_produk', compact('data_produk'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('master_produk.create');
    }

    // 3. SIMPAN DATA
    public function store(Request $request)
    {
        // Validasi Input Sesuai Kolom Database
        $request->validate([
            'nama_produk'    => 'required|string|max:100',
            'tenacity_min'   => 'required|numeric',
            'tenacity_max'   => 'required|numeric',
            'elongation_min' => 'required|numeric',
            'elongation_max' => 'required|numeric',
            'denier_min'     => 'required|numeric',
            'denier_max'     => 'required|numeric',
            'deskripsi_master' => 'nullable' // Boleh dikosongkan di form
        ]);

        // Siapkan data untuk disimpan
        $data = $request->all();

        // Cek jika deskripsi kosong, isi dengan tanda strip (-) agar database tidak error
        if (empty($data['deskripsi_master'])) {
            $data['deskripsi_master'] = '-';
        }

        // Simpan ke Tabel tbl_master_produk
        MasterProduk::create($data);

        return redirect()->route('master-produk.index')
                         ->with('success', 'Data produk berhasil ditambahkan!');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        // Cari data berdasarkan produk_id (Primary Key)
        $produk = MasterProduk::findOrFail($id);
        
        return view('master_produk.edit', compact('produk'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, $id)
    {
        // Validasi ulang saat edit
        $request->validate([
            'nama_produk'    => 'required|string|max:100',
            'tenacity_min'   => 'required|numeric',
            'tenacity_max'   => 'required|numeric',
            'elongation_min' => 'required|numeric',
            'elongation_max' => 'required|numeric',
            'denier_min'     => 'required|numeric',
            'denier_max'     => 'required|numeric',
        ]);

        $produk = MasterProduk::findOrFail($id);

        // Siapkan data update
        $data = $request->all();
        if (empty($data['deskripsi_master'])) {
            $data['deskripsi_master'] = '-';
        }

        // Lakukan Update
        $produk->update($data);

        return redirect()->route('master-produk.index')
                         ->with('success', 'Data produk berhasil diperbarui!');
    }

    // 6. HAPUS DATA
    public function destroy($id)
    {
        $produk = MasterProduk::findOrFail($id);
        
        // Hapus data
        $produk->delete();

        return redirect()->route('master-produk.index')
                         ->with('success', 'Data produk berhasil dihapus!');
    }
}