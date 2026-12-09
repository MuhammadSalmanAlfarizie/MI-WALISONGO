<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'keterangan',
    ];

    public function jadwalPelajaran()
    {
        return $this->hasMany(
            JadwalPelajaran::class,
            'mata_pelajaran_id'
        );
    }
}
