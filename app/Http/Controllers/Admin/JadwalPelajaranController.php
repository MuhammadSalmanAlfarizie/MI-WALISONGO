<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JadwalPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kelasId = $request->input('kelas_id');
        $hari = $request->input('hari');
        $semester = $request->input('semester');
        $tahunId = $request->input('tahun_ajaran_id');

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $daftarKelas = Kelas::with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $daftarTahun = TahunAjaran::orderByDesc('tanggal_mulai')->get();

        $daftarHari = [
            'Senin', 'Selasa', 'Rabu',
            'Kamis', 'Jumat', 'Sabtu'
        ];

        $jadwal = JadwalPelajaran::with([
            'kelas.tahunAjaran',
            'guru',
            'mataPelajaran'
        ])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('mataPelajaran', function ($m) use ($search) {
                    $m->where('nama_mapel', 'like', "%{$search}%")
                      ->orWhere('kode_mapel', 'like', "%{$search}%");
                })
                ->orWhereHas('guru', function ($g) use ($search) {
                    $g->where('nama_guru', 'like', "%{$search}%");
                })
                ->orWhereHas('kelas', function ($k) use ($search) {
                    $k->where('nama_kelas', 'like', "%{$search}%");
                });
            });
        })
        ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
        ->when($hari, fn($q) => $q->where('hari', $hari))
        ->when($semester, fn($q) => $q->where('semester', $semester))
        ->when($tahunId, function ($q) use ($tahunId) {
            $q->whereHas('kelas', function ($k) use ($tahunId) {
                $k->where('tahun_ajaran_id', $tahunId);
            });
        })
        ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
        ->orderBy('jam_mulai')
        ->paginate(10)
        ->withQueryString();

        $totalJadwal = 0;
        $kelasTerjadwal = 0;
        $mapelTerjadwal = 0;

        if ($tahunAktif) {
            $statistik = JadwalPelajaran::whereHas('kelas', function ($q) use ($tahunAktif) {
                $q->where('tahun_ajaran_id', $tahunAktif->id);
            })->where('semester', $tahunAktif->semester_aktif);

            $totalJadwal = (clone $statistik)->count();

            $kelasTerjadwal = (clone $statistik)
                ->distinct()->count('kelas_id');

            $mapelTerjadwal = (clone $statistik)
                ->distinct()->count('mata_pelajaran_id');
        }

        return view('admin.jadwal_pelajaran.index', compact(
            'jadwal',
            'search',
            'kelasId',
            'hari',
            'semester',
            'tahunId',
            'tahunAktif',
            'daftarKelas',
            'daftarTahun',
            'daftarHari',
            'totalJadwal',
            'kelasTerjadwal',
            'mapelTerjadwal'
        ));
    }

    public function create()
    {
        return view(
            'admin.jadwal_pelajaran.create',
            $this->formData()
        );
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {
            $this->validateJadwal($data);

            JadwalPelajaran::create($data);
        }, 3);

        return redirect()
            ->route('admin.jadwal_pelajaran.index')
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function show(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load([
            'kelas.tahunAjaran',
            'kelas.waliKelas',
            'guru',
            'mataPelajaran'
        ]);

        return view(
            'admin.jadwal_pelajaran.show',
            compact('jadwalPelajaran')
        );
    }

    public function edit(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load('kelas.tahunAjaran');

        if (!$jadwalPelajaran->kelas->tahunAjaran->status) {
            return redirect()
                ->route('admin.jadwal_pelajaran.index')
                ->with('error', 'Jadwal tahun ajaran nonaktif tidak dapat diubah.');
        }

        return view(
            'admin.jadwal_pelajaran.edit',
            array_merge(
                $this->formData(),
                compact('jadwalPelajaran')
            )
        );
    }

    public function update(
        Request $request,
        JadwalPelajaran $jadwalPelajaran
    ) {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data, $jadwalPelajaran) {
            $this->validateJadwal($data, $jadwalPelajaran);

            $jadwalPelajaran->update($data);
        }, 3);

        return redirect()
            ->route('admin.jadwal_pelajaran.index')
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(JadwalPelajaran $jadwalPelajaran)
    {
        $jadwalPelajaran->load('kelas.tahunAjaran');

        if (!$jadwalPelajaran->kelas->tahunAjaran->status) {
            return redirect()
                ->route('admin.jadwal_pelajaran.index')
                ->with('error', 'Riwayat jadwal tahun ajaran nonaktif tidak dapat dihapus.');
        }

        $jadwalPelajaran->delete();

        return redirect()
            ->route('admin.jadwal_pelajaran.index')
            ->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function formData(): array
    {
        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $daftarKelas = Kelas::with('tahunAjaran')
            ->whereHas('tahunAjaran', function ($query) {
                $query->where('status', 1);
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $daftarGuru = Guru::orderBy('nama_guru')->get();

        $daftarMapel = MataPelajaran::orderBy('nama_mapel')->get();

        $daftarHari = [
            'Senin', 'Selasa', 'Rabu',
            'Kamis', 'Jumat', 'Sabtu'
        ];

        return compact(
            'tahunAktif',
            'daftarKelas',
            'daftarGuru',
            'daftarMapel',
            'daftarHari'
        );
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'kelas_id' => [
                'required', 'integer', 'exists:kelas,id'
            ],
            'guru_id' => [
                'required', 'integer', 'exists:guru,id'
            ],
            'mata_pelajaran_id' => [
                'required', 'integer', 'exists:mata_pelajaran,id'
            ],
            'semester' => [
                'required', 'in:Ganjil,Genap'
            ],
            'hari' => [
                'required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'
            ],
            'jam_mulai' => [
                'required', 'date_format:H:i'
            ],
            'jam_selesai' => [
                'required', 'date_format:H:i', 'after:jam_mulai'
            ],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'guru_id.required' => 'Guru wajib dipilih.',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih.',
            'semester.required' => 'Semester wajib dipilih.',
            'hari.required' => 'Hari wajib dipilih.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);
    }

    private function validateJadwal(
        array $data,
        ?JadwalPelajaran $jadwal = null
    ): void
    {
        // Mengunci tahun ajaran untuk menyelaraskan
        // penyimpanan jadwal secara bersamaan.
        $tahunAktif = TahunAjaran::where('status', 1)
            ->lockForUpdate()
            ->first();

        $kelas = Kelas::with('tahunAjaran')
            ->findOrFail($data['kelas_id']);

        if (
            !$tahunAktif ||
            (int) $kelas->tahun_ajaran_id !== (int) $tahunAktif->id
        ) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas harus berada pada tahun ajaran aktif.'
            ]);
        }

        if ($jadwal) {
            $jadwal->refresh();
            $jadwal->load('kelas.tahunAjaran');

            if (
                (int) $jadwal->kelas->tahun_ajaran_id !==
                (int) $tahunAktif->id
            ) {
                throw ValidationException::withMessages([
                    'kelas_id' => 'Riwayat jadwal tahun ajaran nonaktif tidak dapat diubah.'
                ]);
            }
        }

        $bentrok = JadwalPelajaran::where('hari', $data['hari'])
            ->where('semester', $data['semester'])
            ->whereHas('kelas', function ($query) use ($kelas) {
                $query->where(
                    'tahun_ajaran_id',
                    $kelas->tahun_ajaran_id
                );
            })
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai']);

        if ($jadwal) {
            $bentrok->where('id', '!=', $jadwal->id);
        }

        $bentrokKelas = (clone $bentrok)
            ->where('kelas_id', $data['kelas_id'])
            ->exists();

        if ($bentrokKelas) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas sudah memiliki jadwal pada waktu tersebut.'
            ]);
        }

        $bentrokGuru = (clone $bentrok)
            ->where('guru_id', $data['guru_id'])
            ->exists();

        if ($bentrokGuru) {
            throw ValidationException::withMessages([
                'guru_id' => 'Guru sudah memiliki jadwal mengajar pada waktu tersebut.'
            ]);
        }
    }
}
