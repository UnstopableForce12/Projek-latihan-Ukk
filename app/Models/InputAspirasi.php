<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    /** @use HasFactory<\Database\Factories\AspirasiFactory> */
    use HasFactory;

    //protected $guarded = ['id_pelaporan'];
    protected $primaryKey = 'id_pelaporan';

    protected $table = 'input_aspirasi';
    
    protected $fillable = ['lokasi', 'aspirasi', 'id_kategori', 'nis'];

    public function siswa() {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function kategori() {
        return $this->hasOne(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function tanggapan() {
        return $this->hasOne(Aspirasi::class, 'id_pelaporan', 'id_pelaporan');
    }
}
