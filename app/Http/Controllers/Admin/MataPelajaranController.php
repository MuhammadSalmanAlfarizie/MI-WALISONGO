<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $mataPelajaran = MataPelajaran::query()
            ->withCount('jadwalPelajaran')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_mapel', 'like', "%{$search}%")
                        ->orWhere('nama_mapel', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_mapel')
            ->paginate(10)
            ->withQueryString();

        $totalMapel = MataPelajaran::count();

        $mapelTerjadwal = MataPelajaran::has('jadwalPelajaran')
            ->count();

        $mapelBelumTerjadwal = $totalMapel - $mapelTerjadwal;

        return view('admin.mata_pelajaran.index', compact(
            'mataPelajaran',
            'search',
            'totalMapel',
            'mapelTerjadwal',
            'mapelBelumTerjadwal'
        ));
    }

    public function create()
    {
        return view('admin.mata_pelajaran.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        MataPelajaran::create($data);

        return redirect()
            ->route('admin.mata_pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->loadCount('jadwalPelajaran');

        return view(
            'admin.mata_pelajaran.show',
            compact('mataPelajaran')
        );
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        return view(
            'admin.mata_pelajaran.edit',
            compact('mataPelajaran')
        );
    }

    public function update(
        Request $request,
        MataPelajaran $mataPelajaran
    ) {
        $data = $this->validateData(
            $request,
            $mataPelajaran
        );

        $mataPelajaran->update($data);

        return redirect()
            ->route('admin.mata_pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        if ($mataPelajaran->jadwalPelajaran()->exists()) {
            return redirect()
                ->route('admin.mata_pelajaran.index')
                ->with(
                    'error',
                    'Mata pelajaran tidak dapat dihapus karena masih digunakan pada jadwal pelajaran.'
                );
        }

        try {
            $mataPelajaran->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.mata_pelajaran.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.mata_pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    private function validateData(
        Request $request,
        ?MataPelajaran $mataPelajaran = null
    ): array
    {
        if (is_string($request->input('kode_mapel'))) {
            $request->merge([
                'kode_mapel' => strtoupper(
                    trim($request->input('kode_mapel'))
                ),
            ]);
        }

        $uniqueRule = Rule::unique(
            'mata_pelajaran',
            'kode_mapel'
        );

        if ($mataPelajaran) {
            $uniqueRule->ignore($mataPelajaran->id);
        }

        return $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:30',
                $uniqueRule,
            ],

            'nama_mapel' => [
                'required',
                'string',
                'max:150',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'kode_mapel.max' => 'Kode mata pelajaran maksimal 30 karakter.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.max' => 'Nama mata pelajaran maksimal 150 karakter.',
            'keterangan.max' => 'Keterangan maksimal 5000 karakter.',
        ]);
    }
}
