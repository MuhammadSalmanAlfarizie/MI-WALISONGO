<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Models\JadwalPelajaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AkademikController extends Controller
{
    private function dataAkademik(Request $request): array
    {
        $siswa = $request->user()->siswa;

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

        return compact(
            'siswa',
            'tahunAktif',
            'kelas',
            'jadwal'
        );
    }

    public function dataDiri(Request $request)
    {
        $data = $this->dataAkademik($request);

        if (!$data['siswa']) {
            return view('siswa.akademik.belum-terhubung');
        }

        return view('siswa.akademik.data-diri', $data);
    }

    public function kelas(Request $request)
    {
        $data = $this->dataAkademik($request);

        if (!$data['siswa']) {
            return view('siswa.akademik.belum-terhubung');
        }

        return view('siswa.akademik.kelas', $data);
    }

    public function jadwal(Request $request)
    {
        $data = $this->dataAkademik($request);

        if (!$data['siswa']) {
            return view('siswa.akademik.belum-terhubung');
        }

        $hari = $request->input('hari');

        $daftarHari = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        if (in_array($hari, $daftarHari)) {
            $data['jadwal'] = $data['jadwal']
                ->where('hari', $hari);
        }

        $data['hari'] = $hari;
        $data['daftarHari'] = $daftarHari;

        return view('siswa.akademik.jadwal', $data);
    }

    public function mataPelajaran(Request $request)
    {
        $data = $this->dataAkademik($request);

        if (!$data['siswa']) {
            return view('siswa.akademik.belum-terhubung');
        }

        $data['mataPelajaran'] = $data['jadwal']
            ->pluck('mataPelajaran')
            ->filter()
            ->unique('id')
            ->sortBy('nama_mapel')
            ->values();

        return view(
            'siswa.akademik.mata-pelajaran',
            $data
        );
    }

    public function guru(Request $request)
    {
        $data = $this->dataAkademik($request);

        if (!$data['siswa']) {
            return view('siswa.akademik.belum-terhubung');
        }

        $data['guru'] = $data['jadwal']
            ->pluck('guru')
            ->filter()
            ->unique('id')
            ->sortBy('nama_guru')
            ->values();

        return view('siswa.akademik.guru', $data);
    }

    public function riwayatKelas(Request $request)
    {
        $siswa = $request->user()->siswa;

        if (!$siswa) {
            return view('siswa.akademik.belum-terhubung');
        }

        $riwayatKelas = $siswa->siswaKelas()
            ->with([
                'kelas.tahunAjaran',
                'kelas.waliKelas'
            ])
            ->get()
            ->sortByDesc(function ($item) {
                return $item->kelas?->tahunAjaran?->tanggal_mulai;
            })
            ->values();

        return view(
            'siswa.akademik.riwayat-kelas',
            compact('siswa', 'riwayatKelas')
        );
    }

    public function pengumuman(Request $request)
    {
        $search = $request->input('search');

        $pengumuman = Pengumuman::published()
            ->with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('isi', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view(
            'siswa.akademik.pengumuman',
            compact('pengumuman', 'search')
        );
    }

    public function detailPengumuman($id)
    {
        $pengumuman = Pengumuman::published()
            ->with('user')
            ->findOrFail($id);

        return view(
            'siswa.akademik.detail-pengumuman',
            compact('pengumuman')
        );
    }

    public function profilSekolah()
    {
        return view('siswa.akademik.profil-sekolah');
    }

    public function foto(Request $request)
    {
        $siswa = $request->user()->siswa;

        abort_unless(
            $siswa &&
            $siswa->foto &&
            Storage::disk('local')->exists($siswa->foto),
            404
        );

        return Storage::disk('local')->response(
            $siswa->foto,
            null,
            ['Cache-Control' => 'private, no-store']
        );
    }
}
