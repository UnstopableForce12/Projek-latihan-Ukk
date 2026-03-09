<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\SiswaFactory> */
    use HasFactory;

    protected $primaryKey = 'nis';

    protected $table = 'siswas';

    protected $fillable = ['nis', 'password'];

    //protected $casts = [
    //    'password' => 'hashed'
    //];

    public function inputAspirasi() {
        return $this->hasMany(InputAspirasi::class, 'nis', 'nis');
    }
}
