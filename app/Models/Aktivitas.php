<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $table = 'aktivitas';
    protected $fillable = ['nama_aktivitas', 'deskripsi', 'tanggal', 'status'];
    protected $casts = [
        'status' => 'boolean',
    ];

}
