<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru'; // Nama tabel yang sesuai dengan database
    protected $fillable = [
        'nip', // NIP Guru
        'nama_guru', // Nama Guru
        'password', // Username untuk login
        'password_plain', // Password untuk login
    ];

    public $timestamps = false; // Jika tabel tidak memiliki kolom created_at dan updated_at    

    protected $hidden = [
        'password_plain', // Sembunyikan password saat mengambil data
    ];
}
