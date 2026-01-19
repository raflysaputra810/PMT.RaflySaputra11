<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilUji extends Model
{
    use HasFactory;

    protected $table = 'tbl_hasil_uji';
    protected $primaryKey = 'uji_id';
    public $timestamps = false;

    protected $fillable = [
        'produksi_id',
        'user_id',
        'tgl_cek_uji',
        'hasil_kekuatan_uji',
        'hasil_mulur_uji',
        'hasil_denier_uji',
        'cek_fisik_uji',
        'status_akhir_uji',
        'catatan_uji',
    ];

    // Relasi ke Produksi (Batch mana yang dites?)
    public function produksi()
    {
        return $this->belongsTo(Produksi::class, 'produksi_id', 'produksi_id');
    }

    // Relasi ke User (Siapa petugas yang ngetes?)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}