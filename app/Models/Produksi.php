<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    use HasFactory;

    protected $table = 'tbl_produksi';
    protected $primaryKey = 'produksi_id';
    public $timestamps = false;

    protected $fillable = [
        'nomor_produksi',
        'produk_id',
        'tgl_produksi',
        'shift_produksi',
    ];

    // Relasi Balik: Setiap data produksi pasti punya 1 jenis Master Produk
    public function masterProduk()
    {
        return $this->belongsTo(MasterProduk::class, 'produk_id', 'produk_id');
    }

    // Relasi: Satu batch produksi bisa dites di Hasil Uji
    public function hasilUji()
    {
        return $this->hasMany(HasilUji::class, 'produksi_id', 'produksi_id');
    }
}