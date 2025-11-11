<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'ormawa_id',
        'jenis_id',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relasi ke ORMAWA
    public function ormawa()
    {
        return $this->belongsTo(Ormawa::class);
    }

    // Relasi ke Jenis Kegiatan
    public function jenis()
    {
        return $this->belongsTo(JenisKegiatan::class, 'jenis_id');
    }

    // Relasi ke Dokumen
    public function dokumen()
    {
        return $this->hasMany(Dokumen::class);
    }
}
