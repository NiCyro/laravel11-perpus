<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota_m extends Model
{
    use HasFactory;

    protected $table = 'mst_anggota';
    protected $primaryKey = 'ID_Anggota';
    public $timestamps = false; // <-- Tambahkan jika tabel tidak punya created_at & updated_at

    protected $fillable = ['Nim', 'Nama', 'Prodi'];
}
