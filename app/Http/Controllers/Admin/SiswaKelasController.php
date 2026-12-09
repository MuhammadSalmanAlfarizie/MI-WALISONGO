<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiswaKelas;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class SiswaKelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kelasId = $request->input('kelas_id');
        $tahunAjaranId = $request->input('tahun_ajaran_id');

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $daftarTahunAjaran = TahunAjaran::orderByDesc(
            'tanggal_mulai'
        )->get();

        $daftarKelas = Kelas::with('tahunAjaran')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $penempatan = SiswaKelas::with([
            'siswa',
            'kelas.waliKelas',
            'kelas.tahunAjaran',
        ])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('siswa', function ($q) use ($search) {
                    $q->where(function ($s) use ($search) {
                        $s->where('nama_siswa', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%")
                            ->orWhere('nisn', 'like', "%{$search}%");
                    });
                });
            })
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($tahunAjaranId, function ($query) use ($tahunAjaranId) {
                $query->whereHas('kelas', function ($q) use ($tahunAjaranId) {
                    $q->where('tahun_ajaran_id', $tahunAjaranId);
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalSiswa = Siswa::where('status', 'Aktif')->count();

        $siswaDitempatkan = 0;

        if ($tahunAktif) {
            $siswaDitempatkan = Siswa::where('status', 'Aktif')
                ->whereHas('siswaKelas.kelas', function ($query) use ($tahunAktif) {
                    $query->where('tahun_ajaran_id', $tahunAktif->id);
                })
                ->count();
        }

        $siswaBelumDitempatkan = $totalSiswa - $siswaDitempatkan;

        return view('admin.siswa_kelas.index', compact(
            'penempatan',
            'search',
            'kelasId',
            'tahunAjaranId',
            'tahunAktif',
            'daftarTahunAjaran',
            'daftarKelas',
            'totalSiswa',
            'siswaDitempatkan',
            'siswaBelumDitempatkan'
        ));
    }

    public function create()
    {
        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $daftarSiswa = Siswa::where('status', 'Aktif')
            ->orderBy('nama_siswa')
            ->get();

        $daftarKelas = Kelas::with('tahunAjaran')
            ->whereHas('tahunAjaran', function ($query) {
                $query->where('status', 1);
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa_kelas.create', compact(
            'tahunAktif',
            'daftarSiswa',
            'daftarKelas'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {

            Siswa::whereKey($data['siswa_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->validatePenempatan($data);

            SiswaKelas::create($data);
        });

        return redirect()
            ->route('admin.siswa_kelas.index')
            ->with('success', 'Siswa berhasil ditempatkan ke kelas.');
    }

    public function show(SiswaKelas $siswaKelas)
    {
        $siswaKelas->load([
            'siswa',
            'kelas.waliKelas',
            'kelas.tahunAjaran',
        ]);

        $riwayatKelas = SiswaKelas::with([
            'kelas.tahunAjaran',
            'kelas.waliKelas',
        ])
            ->where('siswa_id', $siswaKelas->siswa_id)
            ->orderByDesc('id')
            ->get();

        return view('admin.siswa_kelas.show', compact(
            'siswaKelas',
            'riwayatKelas'
        ));
    }

    public function edit(SiswaKelas $siswaKelas)
    {
        $siswaKelas->load([
            'siswa',
            'kelas.tahunAjaran',
        ]);

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $daftarSiswa = Siswa::where(
            'id',
            $siswaKelas->siswa_id
        )->get();

        $daftarKelas = Kelas::with('tahunAjaran')
            ->where(
                'tahun_ajaran_id',
                $siswaKelas->kelas->tahun_ajaran_id
            )
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa_kelas.edit', compact(
            'siswaKelas',
            'tahunAktif',
            'daftarSiswa',
            'daftarKelas'
        ));
    }

    public function update(
        Request $request,
        SiswaKelas $siswaKelas
    ) {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data, $siswaKelas) {

            Siswa::whereKey($siswaKelas->siswa_id)
                ->lockForUpdate()
                ->firstOrFail();

            $siswaKelas->refresh();

            $this->validatePenempatan(
                $data,
                $siswaKelas
            );

            $siswaKelas->update($data);
        });

        return redirect()
            ->route('admin.siswa_kelas.index')
            ->with('success', 'Penempatan siswa berhasil diperbarui.');
    }

    public function destroy(SiswaKelas $siswaKelas)
    {
        $siswaKelas->load('kelas.tahunAjaran');

        if (!$siswaKelas->kelas->tahunAjaran->status) {
            return redirect()
                ->route('admin.siswa_kelas.index')
                ->with(
                    'error',
                    'Riwayat penempatan pada tahun ajaran nonaktif tidak dapat dihapus.'
                );
        }

        try {
            $siswaKelas->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.siswa_kelas.index')
                ->with('error', 'Penempatan siswa tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.siswa_kelas.index')
            ->with('success', 'Penempatan siswa berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'siswa_id' => [
                'required',
                'integer',
                'exists:siswa,id',
            ],

            'kelas_id' => [
                'required',
                'integer',
                'exists:kelas,id',
            ],
        ], [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Data siswa tidak ditemukan.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Data kelas tidak ditemukan.',
        ]);
    }

    private function validatePenempatan(
        array $data,
        ?SiswaKelas $penempatan = null
    ): void
    {
        $siswa = Siswa::findOrFail($data['siswa_id']);

        $kelas = Kelas::with('tahunAjaran')
            ->findOrFail($data['kelas_id']);

        if ($siswa->status !== 'Aktif') {
            throw ValidationException::withMessages([
                'siswa_id' => 'Hanya siswa berstatus aktif yang dapat ditempatkan.',
            ]);
        }

        if (!$kelas->tahunAjaran?->status) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas harus berada pada tahun ajaran aktif.',
            ]);
        }

        if ($penempatan) {

            $penempatan->load('kelas.tahunAjaran');

            if ((int) $data['siswa_id'] !== (int) $penempatan->siswa_id) {
                throw ValidationException::withMessages([
                    'siswa_id' => 'Identitas siswa tidak dapat diganti.',
                ]);
            }

            if (!$penempatan->kelas->tahunAjaran->status) {
                throw ValidationException::withMessages([
                    'kelas_id' => 'Riwayat tahun ajaran nonaktif tidak dapat diubah.',
                ]);
            }

            if (
                (int) $kelas->tahun_ajaran_id !==
                (int) $penempatan->kelas->tahun_ajaran_id
            ) {
                throw ValidationException::withMessages([
                    'kelas_id' => 'Untuk tahun ajaran baru, buat penempatan baru.',
                ]);
            }
        }

        $query = SiswaKelas::where(
            'siswa_id',
            $data['siswa_id']
        )->whereHas('kelas', function ($q) use ($kelas) {
            $q->where(
                'tahun_ajaran_id',
                $kelas->tahun_ajaran_id
            );
        });

        if ($penempatan) {
            $query->where('id', '!=', $penempatan->id);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'siswa_id' => 'Siswa sudah memiliki kelas pada tahun ajaran tersebut. Gunakan fitur edit untuk memindahkan kelas.',
            ]);
        }
    }
}
