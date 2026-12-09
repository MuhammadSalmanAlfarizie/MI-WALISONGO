<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'nis',
        'nisn',
        'nama_siswa',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_orang_tua',
        'no_hp_orang_tua',
        'foto',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi akun login
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi penempatan siswa
    public function siswaKelas()
    {
        return $this->hasMany(SiswaKelas::class, 'siswa_id');
    }

    // Relasi kelas
    public function kelas()
    {
        return $this->belongsToMany(
            Kelas::class,
            'siswa_kelas',
            'siswa_id',
            'kelas_id'
        )->withTimestamps();
    }
}
