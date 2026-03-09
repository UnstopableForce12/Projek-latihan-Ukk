<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    /** @use HasFactory<\Database\Factories\KategoriFactory> */
    use HasFactory;

    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = ['judul_kategori', 'keterangan_kategori'];

    public function inputAspirasi() {
        return $this->belongsTo(InputAspirasi::class, 'id_kategori', 'id_kategori');
    }
}
