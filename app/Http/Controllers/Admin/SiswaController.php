<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class SiswaController extends Controller
{
    // Menampilkan data siswa
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $siswa = Siswa::query()
            ->with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', "%{$search}%")
                      ->orWhere('nis', 'like', "%{$search}%")
                      ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', compact(
            'siswa',
            'search',
            'status'
        ));
    }

    // Menampilkan form tambah siswa
    public function create()
    {
        $users = User::where('role', 'siswa')
            ->whereDoesntHave('siswa')
            ->orderBy('name')
            ->get();

        return view('admin.siswa.create', compact('users'));
    }

    // Menyimpan data siswa
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('siswa', 'local');

            abort_unless($fotoBaru, 500, 'Upload foto gagal.');

            $data['foto'] = $fotoBaru;
        }

        try {
            Siswa::create($data);
        } catch (\Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('local')->delete($fotoBaru);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Menampilkan detail siswa
    public function show(Siswa $siswa)
    {
        $siswa->load('user');

        return view('admin.siswa.show', compact('siswa'));
    }

    // Menampilkan form edit siswa
    public function edit(Siswa $siswa)
    {
        $users = User::where('role', 'siswa')
            ->where(function ($query) use ($siswa) {
                $query->whereDoesntHave('siswa')
                      ->orWhere('id', $siswa->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.siswa.edit', compact(
            'siswa',
            'users'
        ));
    }

    // Memperbarui data siswa
    public function update(Request $request, Siswa $siswa)
    {
        $data = $this->validateData($request, $siswa);

        $fotoLama = $siswa->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('siswa', 'local');

            abort_unless($fotoBaru, 500, 'Upload foto gagal.');

            $data['foto'] = $fotoBaru;
        } else {
            unset($data['foto']);
        }

        try {
            $siswa->update($data);
        } catch (\Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('local')->delete($fotoBaru);
            }

            throw $e;
        }

        if ($fotoBaru && $fotoLama) {
            Storage::disk('local')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menghapus data siswa
    public function destroy(Siswa $siswa)
    {
        if ($siswa->siswaKelas()->exists()) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('error', 'Siswa masih memiliki riwayat kelas.');
        }

        $foto = $siswa->foto;

        try {
            $siswa->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.siswa.index')
                ->with('error', 'Data siswa tidak dapat dihapus.');
        }

        if ($foto) {
            Storage::disk('local')->delete($foto);
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    // Menampilkan foto siswa secara privat
    public function foto(Siswa $siswa)
    {
        abort_unless(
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

    // Validasi tambah dan edit
    private function validateData(
        Request $request,
        ?Siswa $siswa = null
    ): array
    {
        $nisRule = Rule::unique('siswa', 'nis');
        $nisnRule = Rule::unique('siswa', 'nisn');
        $userRule = Rule::unique('siswa', 'user_id');

        if ($siswa) {
            $nisRule->ignore($siswa->id);
            $nisnRule->ignore($siswa->id);
            $userRule->ignore($siswa->id);
        }

        return $request->validate([
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'siswa'),
                $userRule,
            ],

            'nis' => [
                'required',
                'string',
                'max:30',
                $nisRule,
            ],

            'nisn' => [
                'nullable',
                'string',
                'max:30',
                $nisnRule,
            ],

            'nama_siswa' => 'required|string|max:150',

            'jenis_kelamin' => 'required|in:L,P',

            'tempat_lahir' => 'nullable|string|max:100',

            'tanggal_lahir' => 'nullable|date|before_or_equal:today',

            'alamat' => 'nullable|string',

            'nama_orang_tua' => 'nullable|string|max:150',

            'no_hp_orang_tua' => 'nullable|string|max:25',

            'status' => 'required|in:Aktif,Lulus,Pindah',

            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
