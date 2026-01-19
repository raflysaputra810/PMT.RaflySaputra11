<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Userr extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_user';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'passwd_user', // Sesuai DB
        'nama_user',
        'role_user',
    ];

    protected $hidden = [
        'passwd_user', // Sembunyikan password saat data diambil
    ];

    // Override fungsi bawaan Laravel untuk mengambil password
    // Karena kolom di DB namanya 'passwd_user', bukan 'password'
    public function getAuthPassword()
    {
        return $this->passwd_user;
    }
}