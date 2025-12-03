<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjam_m extends Model
{
    use HasFactory;

    protected $table = 'mst_pinjam';
    protected $primaryKey = 'id';

    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tgl_pinjam',
        'tgl_kembali'
    ];

    // Relasi ke anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota_m::class, 'anggota_id', 'ID_Anggota');
    }

    // Relasi ke buku
    public function buku()
    {
        return $this->belongsTo(Buku_m::class, 'buku_id', 'ID_Buku');
    }
}
