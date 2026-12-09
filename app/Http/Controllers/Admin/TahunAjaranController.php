<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class TahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $tahunAjaran = TahunAjaran::query()
            ->when($search, function ($query) use ($search) {
                $query->where(
                    'nama_tahun_ajaran',
                    'like',
                    "%{$search}%"
                );
            })
            ->when(in_array($status, ['0', '1'], true),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->orderByDesc('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();

        $tahunAktif = TahunAjaran::where('status', 1)->first();

        return view('admin.tahun_ajaran.index', compact(
            'tahunAjaran',
            'tahunAktif',
            'search',
            'status'
        ));
    }

    public function create()
    {
        return view('admin.tahun_ajaran.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {
            if ($data['status']) {
                TahunAjaran::where('status', 1)
                    ->update(['status' => 0]);
            }

            TahunAjaran::create($data);
        });

        return redirect()
            ->route('admin.tahun_ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function show(TahunAjaran $tahunAjaran)
    {
        $tahunAjaran->loadCount('kelas');

        return view(
            'admin.tahun_ajaran.show',
            compact('tahunAjaran')
        );
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view(
            'admin.tahun_ajaran.edit',
            compact('tahunAjaran')
        );
    }

    public function update(
        Request $request,
        TahunAjaran $tahunAjaran
    ) {
        $data = $this->validateData($request, $tahunAjaran);

        DB::transaction(function () use ($data, $tahunAjaran) {
            if ($data['status']) {
                TahunAjaran::where('id', '!=', $tahunAjaran->id)
                    ->where('status', 1)
                    ->update(['status' => 0]);
            }

            $tahunAjaran->update($data);
        });

        return redirect()
            ->route('admin.tahun_ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->status) {
            return redirect()
                ->route('admin.tahun_ajaran.index')
                ->with('error', 'Tahun ajaran aktif tidak dapat dihapus.');
        }

        if ($tahunAjaran->kelas()->exists()) {
            return redirect()
                ->route('admin.tahun_ajaran.index')
                ->with('error', 'Tahun ajaran masih memiliki data kelas.');
        }

        try {
            $tahunAjaran->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.tahun_ajaran.index')
                ->with('error', 'Tahun ajaran tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.tahun_ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    private function validateData(
        Request $request,
        ?TahunAjaran $tahunAjaran = null
    ): array
    {
        $uniqueRule = Rule::unique(
            'tahun_ajaran',
            'nama_tahun_ajaran'
        );

        if ($tahunAjaran) {
            $uniqueRule->ignore($tahunAjaran->id);
        }

        return $request->validate([
            'nama_tahun_ajaran' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
                $uniqueRule,
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^\d{4}\/\d{4}$/', $value)) {
                        return;
                    }

                    [$awal, $akhir] = explode('/', $value);

                    if ((int) $akhir !== (int) $awal + 1) {
                        $fail('Tahun ajaran harus berurutan.');
                    }
                },
            ],

            'tanggal_mulai' => 'required|date',

            'tanggal_selesai' => 'required|date|after:tanggal_mulai',

            'semester_aktif' => 'required|in:Ganjil,Genap',

            'status' => 'required|boolean',
        ]);
    }
}
