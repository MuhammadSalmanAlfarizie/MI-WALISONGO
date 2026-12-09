<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Models\JadwalPelajaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $siswa = $user->siswa;

        $tahunAktif = TahunAjaran::where('status', 1)
            ->first();

        $kelas = null;

        if ($siswa && $tahunAktif) {
            $kelas = $siswa->kelas()
                ->with(['waliKelas', 'tahunAjaran'])
                ->where('kelas.tahun_ajaran_id', $tahunAktif->id)
                ->first();
        }

        $jadwal = collect();

        if ($kelas && $tahunAktif) {
            $jadwal = JadwalPelajaran::with([
                    'guru',
                    'mataPelajaran'
                ])
                ->where('kelas_id', $kelas->id)
                ->where('semester', $tahunAktif->semester_aktif)
                ->orderByRaw("
                    FIELD(hari,
                        'Senin',
                        'Selasa',
                        'Rabu',
                        'Kamis',
                        'Jumat',
                        'Sabtu'
                    )
                ")
                ->orderBy('jam_mulai')
                ->get();
        }

        $totalMapel = $jadwal
            ->pluck('mata_pelajaran_id')
            ->unique()
            ->count();

        $totalGuru = $jadwal
            ->pluck('guru_id')
            ->unique()
            ->count();

        $totalJadwal = $jadwal->count();

        $hariIni = now('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('l');

        $tanggalHariIni = now('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('l, d F Y');

        $jadwalHariIni = $jadwal
            ->where('hari', $hariIni)
            ->values();

        $jadwalMingguan = $jadwal->take(5);

        $pengumumanTerbaru = Pengumuman::published()
            ->with('user')
            ->latest('published_at')
            ->take(3)
            ->get();

        $totalPengumuman = Pengumuman::published()
            ->count();

        return view('siswa.dashboard', compact(
            'user',
            'siswa',
            'tahunAktif',
            'kelas',
            'totalMapel',
            'totalGuru',
            'totalJadwal',
            'hariIni',
            'tanggalHariIni',
            'jadwalHariIni',
            'jadwalMingguan',
            'pengumumanTerbaru',
            'totalPengumuman'
        ));
    }
}
