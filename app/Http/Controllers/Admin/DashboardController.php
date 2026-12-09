<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use App\Models\JadwalPelajaran;
use App\Models\Pengumuman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $totalSiswa = Siswa::count();

        $totalSiswaAktif = Siswa::where('status', 'Aktif')->count();

        $totalGuru = Guru::count();

        $totalMapel = MataPelajaran::count();

        $totalKelas = $tahunAktif
            ? Kelas::where('tahun_ajaran_id', $tahunAktif->id)->count()
            : 0;

        $totalAkun = User::count();

        $totalAkunSiswa = User::where('role', 'siswa')->count();

        $akunBelumTerhubung = User::where('role', 'siswa')
            ->whereDoesntHave('siswa')
            ->count();

        $siswaDitempatkan = 0;

        if ($tahunAktif) {
            $siswaDitempatkan = Siswa::where('status', 'Aktif')
                ->whereHas('siswaKelas.kelas', function ($query) use ($tahunAktif) {
                    $query->where('tahun_ajaran_id', $tahunAktif->id);
                })
                ->count();
        }

        $siswaBelumDitempatkan = max(
            0,
            $totalSiswaAktif - $siswaDitempatkan
        );

        $persentasePenempatan = $totalSiswaAktif > 0
            ? round(($siswaDitempatkan / $totalSiswaAktif) * 100, 1)
            : 0;

        $labelTingkat = [
            'Kelas 1',
            'Kelas 2',
            'Kelas 3',
            'Kelas 4',
            'Kelas 5',
            'Kelas 6'
        ];

        $dataTingkat = [];

        for ($tingkat = 1; $tingkat <= 6; $tingkat++) {

            $jumlah = 0;

            if ($tahunAktif) {
                $jumlah = Siswa::where('status', 'Aktif')
                    ->whereHas('siswaKelas.kelas', function ($query) use ($tahunAktif, $tingkat) {
                        $query->where('tahun_ajaran_id', $tahunAktif->id)
                            ->where('tingkat', $tingkat);
                    })
                    ->count();
            }

            $dataTingkat[] = $jumlah;
        }

        $statusSiswa = [
            Siswa::where('status', 'Aktif')->count(),
            Siswa::where('status', 'Lulus')->count(),
            Siswa::where('status', 'Pindah')->count()
        ];

        $totalJadwal = 0;

        if ($tahunAktif) {
            $totalJadwal = JadwalPelajaran::whereHas('kelas', function ($query) use ($tahunAktif) {
                $query->where('tahun_ajaran_id', $tahunAktif->id);
            })
                ->where('semester', $tahunAktif->semester_aktif)
                ->count();
        }

        $siswaTerbaru = Siswa::latest('id')->take(5)->get();

        $totalPengumuman = Pengumuman::count();

        $pengumumanPublished = Pengumuman::published()->count();

        $pengumumanDraft = Pengumuman::where('status', 'draft')->count();

        $pengumumanTerbaru = Pengumuman::with('user')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'tahunAktif',
            'totalSiswa',
            'totalSiswaAktif',
            'totalGuru',
            'totalMapel',
            'totalKelas',
            'totalAkun',
            'totalAkunSiswa',
            'akunBelumTerhubung',
            'siswaDitempatkan',
            'siswaBelumDitempatkan',
            'persentasePenempatan',
            'labelTingkat',
            'dataTingkat',
            'statusSiswa',
            'totalJadwal',
            'siswaTerbaru',
            'totalPengumuman',
            'pengumumanPublished',
            'pengumumanDraft',
            'pengumumanTerbaru'
        ));
    }
}
