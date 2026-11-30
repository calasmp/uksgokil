<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = ['nis', 'nama', 'kelas', 'jenis_kelamin'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}