<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'wali_kelas_id',
        'tahun_ajaran_id',
    ];

    protected $casts = [
        'tingkat' => 'integer',
    ];

    public function waliKelas()
    {
        return $this->belongsTo(
            Guru::class,
            'wali_kelas_id'
        );
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(
            TahunAjaran::class,
            'tahun_ajaran_id'
        );
    }

    public function siswaKelas()
    {
        return $this->hasMany(
            SiswaKelas::class,
            'kelas_id'
        );
    }

    public function siswa()
    {
        return $this->belongsToMany(
            Siswa::class,
            'siswa_kelas',
            'kelas_id',
            'siswa_id'
        )->withTimestamps();
    }

    public function jadwalPelajaran()
    {
        return $this->hasMany(
            JadwalPelajaran::class,
            'kelas_id'
        );
    }
}
