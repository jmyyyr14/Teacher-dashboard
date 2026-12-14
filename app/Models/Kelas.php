<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas'; // Nama tabelnya
    protected $fillable = [
        'nama_kelas',
    ];

    // Relasi ke Materi (satu kelas punya banyak materi)
    public function materis()
    {
        return $this->hasMany(Materi::class);
    }
}
