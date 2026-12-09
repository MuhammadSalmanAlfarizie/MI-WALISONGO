<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tingkat = $request->input('tingkat');
        $tahunAjaranId = $request->input('tahun_ajaran_id');

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        $daftarTahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')
            ->get();

        $kelas = Kelas::query()
            ->with(['waliKelas', 'tahunAjaran'])
            ->withCount('siswaKelas')

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kelas', 'like', "%{$search}%")
                        ->orWhereHas('waliKelas', function ($guru) use ($search) {
                            $guru->where('nama_guru', 'like', "%{$search}%");
                        });
                });
            })

            ->when($tingkat, function ($query) use ($tingkat) {
                $query->where('tingkat', $tingkat);
            })

            ->when($tahunAjaranId, function ($query) use ($tahunAjaranId) {
                $query->where('tahun_ajaran_id', $tahunAjaranId);
            })

            ->orderByDesc('tahun_ajaran_id')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $queryAktif = Kelas::where(
            'tahun_ajaran_id',
            $tahunAktif?->id
        );

        $totalKelas = (clone $queryAktif)->count();

        $totalSiswa = (clone $queryAktif)
            ->withCount('siswaKelas')
            ->get()
            ->sum('siswa_kelas_count');

        $totalTingkat = (clone $queryAktif)
            ->distinct()
            ->count('tingkat');

        return view('admin.kelas.index', compact(
            'kelas',
            'search',
            'tingkat',
            'tahunAjaranId',
            'tahunAktif',
            'daftarTahunAjaran',
            'totalKelas',
            'totalSiswa',
            'totalTingkat'
        ));
    }

    public function create()
    {
        $guru = Guru::orderBy('nama_guru')->get();

        $daftarTahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')
            ->get();

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        return view('admin.kelas.create', compact(
            'guru',
            'daftarTahunAjaran',
            'tahunAktif'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        Kelas::create($data);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show(Kelas $kelas)
    {
        $kelas->load([
            'waliKelas',
            'tahunAjaran',
            'siswaKelas.siswa'
        ]);

        $kelas->loadCount([
            'siswaKelas',
            'jadwalPelajaran'
        ]);

        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit(Kelas $kelas)
    {
        $guru = Guru::orderBy('nama_guru')->get();

        $daftarTahunAjaran = TahunAjaran::orderByDesc('tanggal_mulai')
            ->get();

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        return view('admin.kelas.edit', compact(
            'kelas',
            'guru',
            'daftarTahunAjaran',
            'tahunAktif'
        ));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $this->validateData($request, $kelas);

        if (
            (int) $data['tahun_ajaran_id'] !== (int) $kelas->tahun_ajaran_id
            && (
                $kelas->siswaKelas()->exists()
                || $kelas->jadwalPelajaran()->exists()
            )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'tahun_ajaran_id' =>
                        'Tahun ajaran tidak dapat diubah karena kelas sudah memiliki siswa atau jadwal pelajaran.'
                ]);
        }

        $kelas->update($data);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        if ($kelas->siswaKelas()->exists()) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        if ($kelas->jadwalPelajaran()->exists()) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki jadwal pelajaran.');
        }

        try {
            $kelas->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Data kelas tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }

    private function validateData(
        Request $request,
        ?Kelas $kelas = null
    ): array
    {
        $uniqueRule = Rule::unique('kelas', 'nama_kelas')
            ->where(function ($query) use ($request) {
                return $query->where(
                    'tahun_ajaran_id',
                    $request->input('tahun_ajaran_id')
                );
            });

        if ($kelas) {
            $uniqueRule->ignore($kelas->id);
        }

        return $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:30',
                $uniqueRule,
            ],

            'tingkat' => [
                'required',
                'integer',
                'between:1,6',
            ],

            'wali_kelas_id' => [
                'nullable',
                'integer',
                'exists:guru,id',
            ],

            'tahun_ajaran_id' => [
                'required',
                'integer',
                'exists:tahun_ajaran,id',
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan pada tahun ajaran tersebut.',
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'tingkat.between' => 'Tingkat kelas harus antara 1 sampai 6.',
            'wali_kelas_id.exists' => 'Guru yang dipilih tidak ditemukan.',
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran tidak ditemukan.',
        ]);
    }
}
