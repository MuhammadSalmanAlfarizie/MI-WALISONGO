<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $akun = User::with('siswa')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($role, ['admin', 'siswa']),
                fn($q) => $q->where('role', $role)
            )
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalAkun = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalSiswa = User::where('role', 'siswa')->count();

        $belumTerhubung = User::where('role', 'siswa')
            ->whereDoesntHave('siswa')
            ->count();

        return view('admin.akun.index', compact(
            'akun',
            'search',
            'role',
            'totalAkun',
            'totalAdmin',
            'totalSiswa',
            'belumTerhubung'
        ));
    }

    public function create()
    {
        $daftarSiswa = Siswa::whereNull('user_id')
            ->orderBy('nama_siswa')
            ->get();

        return view('admin.akun.create', compact('daftarSiswa'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {
            $akun = new User();

            $akun->name = $data['name'];
            $akun->email = $data['email'];
            $akun->no_hp = $data['no_hp'] ?? null;
            $akun->password = $data['password'];
            $akun->role = 'siswa';

            $akun->save();

            $this->hubungkanSiswa(
                $akun,
                $data['siswa_id'] ?? null
            );
        });

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun siswa berhasil ditambahkan.');
    }

    public function show(User $akun)
    {
        $akun->load('siswa');

        return view('admin.akun.show', compact('akun'));
    }

    public function edit(User $akun)
    {
        abort_unless($akun->role === 'siswa', 403);

        $akun->load('siswa');

        $daftarSiswa = Siswa::where(function ($query) use ($akun) {
                $query->whereNull('user_id')
                      ->orWhere('user_id', $akun->id);
            })
            ->orderBy('nama_siswa')
            ->get();

        return view('admin.akun.edit', compact(
            'akun',
            'daftarSiswa'
        ));
    }

    public function update(Request $request, User $akun)
    {
        abort_unless($akun->role === 'siswa', 403);

        $data = $this->validateData($request, $akun);

        DB::transaction(function () use ($data, $akun) {
            $akun = User::lockForUpdate()->findOrFail($akun->id);

            abort_unless($akun->role === 'siswa', 403);

            if ($akun->email !== $data['email']) {
                $akun->email_verified_at = null;
            }

            $akun->name = $data['name'];
            $akun->email = $data['email'];
            $akun->no_hp = $data['no_hp'] ?? null;

            if (!empty($data['password'])) {
                $akun->password = $data['password'];
                $akun->remember_token = Str::random(60);

                DB::table('sessions')
                    ->where('user_id', $akun->id)
                    ->delete();
            }

            $akun->save();

            $this->hubungkanSiswa(
                $akun,
                $data['siswa_id'] ?? null
            );
        });

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun siswa berhasil diperbarui.');
    }

    public function destroy(User $akun)
    {
        abort_unless($akun->role === 'siswa', 403);

        $foto = $akun->foto;

        $berhasil = DB::transaction(function () use ($akun) {
            $akun = User::lockForUpdate()->findOrFail($akun->id);

            abort_unless($akun->role === 'siswa', 403);

            if ($akun->siswa()->exists()) {
                return false;
            }

            if ($akun->pengumuman()->exists()) {
                return false;
            }

            DB::table('sessions')
                ->where('user_id', $akun->id)
                ->delete();

            $akun->delete();

            return true;
        });

        if (!$berhasil) {
            return back()->with(
                'error',
                'Akun masih terhubung dengan data lain. Lepaskan hubungan terlebih dahulu.'
            );
        }

        if ($foto && Str::startsWith($foto, 'profil/')) {
            Storage::disk('local')->delete($foto);
        }

        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun siswa berhasil dihapus.');
    }

    private function validateData(
        Request $request,
        ?User $akun = null
    ): array {
        $emailRule = Rule::unique('users', 'email');

        if ($akun) {
            $emailRule->ignore($akun->id);
        }

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                $emailRule
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:25'
            ],
            'password' => [
                $akun ? 'nullable' : 'required',
                'string',
                'min:8',
                'max:72',
                'confirmed'
            ],
            'siswa_id' => [
                'nullable',
                'integer',
                'exists:siswa,id'
            ],
        ]);
    }

    private function hubungkanSiswa(
        User $akun,
        $siswaId
    ): void {
        $siswa = null;

        if ($siswaId) {
            $siswa = Siswa::lockForUpdate()
                ->findOrFail($siswaId);

            if (
                $siswa->user_id !== null &&
                (int) $siswa->user_id !== (int) $akun->id
            ) {
                throw ValidationException::withMessages([
                    'siswa_id' =>
                        'Data siswa sudah terhubung dengan akun lain.'
                ]);
            }
        }

        Siswa::where('user_id', $akun->id)
            ->update(['user_id' => null]);

        if ($siswa) {
            $siswa->user_id = $akun->id;
            $siswa->save();
        }
    }
}
