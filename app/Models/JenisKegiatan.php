<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKegiatan extends Model
{
    use HasFactory;

    protected $table = 'jenis_kegiatan';

    protected $fillable = [
        'nama',
    ];

    // Relasi: satu jenis kegiatan bisa dipakai oleh banyak kegiatan
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'jenis_id');
    }
}
