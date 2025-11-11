<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ormawa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'kontak',
    ];

    // Relasi: satu ormawa punya banyak user (pengurus)
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relasi: satu ormawa punya banyak kegiatan
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class);
    }
}
