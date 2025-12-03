<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku_m extends Model
{
    use HasFactory;

    protected $table = 'mst_buku';
    protected $primaryKey = 'ID_Buku';
    public $timestamps = false;

    protected $fillable = ['Judul', 'Pengarang', 'Kategori'];

    // --- fungsi tambahan ---
    public function get_records($criteria = '')
    {
        $result = self::select('*')
            ->when($criteria, function ($query, $criteria) {
                return $query->where('ID_Buku', $criteria);
            })
            ->get();
        return $result;
    }

    public function insert_record($data)
    {
        return self::insert($data);
    }

    public function update_by_id($data, $id)
    {
        return self::where('ID_Buku', $id)->update($data);
    }

    public function delete_by_id($id)
    {
        return self::where('ID_Buku', $id)->delete();
    }
}
