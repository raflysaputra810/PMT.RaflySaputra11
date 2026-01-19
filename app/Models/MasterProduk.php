<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterProduk extends Model
{
    use HasFactory;

    protected $table = 'tbl_master_produk';
    protected $primaryKey = 'produk_id';
    public $timestamps = false;

    protected $fillable = [
        'nama_produk',
        'tenacity_min',
        'tenacity_max',
        'elongation_min',
        'elongation_max',
        'denier_min',
        'denier_max',
        'deskripsi_master',
    ];

    // Relasi: Satu jenis benang bisa diproduksi berkali-kali (banyak batch)
    public function produksi()
    {
        return $this->hasMany(Produksi::class, 'produk_id', 'produk_id');
    }
}