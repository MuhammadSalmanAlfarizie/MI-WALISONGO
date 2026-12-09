<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class GuruController extends Controller
{
    // Menampilkan daftar guru dan pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $guru = Guru::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_guru', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('guru', 'search'));
    }

    // Menampilkan halaman tambah guru
    public function create()
    {
        return view('admin.guru.create');
    }

    // Menyimpan data guru baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'nullable|string|max:30|unique:guru,nip',
            'nama_guru' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'no_hp' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('guru', 'public');
            $data['foto'] = $fotoBaru;
        }

        try {
            Guru::create($data);
        } catch (\Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    // Menampilkan detail guru
    public function show(Guru $guru)
    {
        return view('admin.guru.show', compact('guru'));
    }

    // Menampilkan halaman edit guru
    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    // Memperbarui data guru
    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('guru', 'nip')->ignore($guru->id),
            ],
            'nama_guru' => 'required|string|max:150',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date|before_or_equal:today',
            'no_hp' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoLama = $guru->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('guru', 'public');
            $data['foto'] = $fotoBaru;
        } else {
            unset($data['foto']);
        }

        try {
            $guru->update($data);
        } catch (\Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }

        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // Menghapus data guru
    public function destroy(Guru $guru)
    {
        if ($guru->kelas()->exists() ||
            $guru->jadwalPelajaran()->exists()) {

            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Guru masih terhubung dengan data kelas atau jadwal pelajaran.');
        }

        $foto = $guru->foto;

        try {
            $guru->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Data guru tidak dapat dihapus.');
        }

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
