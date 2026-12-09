<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('siswa');

        return view('profile.index', compact('user'));
    }

    public function edit(Request $request)
    {
        $user = $request->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:25'
            ],
            'current_password' => [
                'required',
                'current_password'
            ],
            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $fotoLama = $user->foto;
        $fotoBaru = null;

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')
                ->store('profil', 'local');

            if (!$fotoBaru) {
                return back()->withErrors([
                    'foto' => 'Foto gagal disimpan.'
                ]);
            }
        }

        try {
            if ($user->email !== $data['email']) {
                $user->email_verified_at = null;
            }

            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->no_hp = $data['no_hp'] ?? null;

            if ($fotoBaru) {
                $user->foto = $fotoBaru;
            }

            $user->save();

        } catch (Throwable $e) {
            if ($fotoBaru) {
                Storage::disk('local')->delete($fotoBaru);
            }

            throw $e;
        }

        if (
            $fotoBaru &&
            $fotoLama &&
            Str::startsWith($fotoLama, 'profil/')
        ) {
            Storage::disk('local')->delete($fotoLama);
        }

        return redirect()
            ->route('profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function editPassword(Request $request)
    {
        $user = $request->user();

        return view('profile.password', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => [
                'required',
                'current_password'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                'different:current_password'
            ],
        ], [
            'current_password.current_password' =>
                'Password lama tidak sesuai.',
            'password.min' =>
                'Password baru minimal 8 karakter.',
            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',
            'password.different' =>
                'Password baru harus berbeda dari password lama.'
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $data, $request) {
            $user->password = $data['password'];
            $user->remember_token = Str::random(60);
            $user->save();

            DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        });

        $request->session()->regenerate();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Password berhasil diperbarui.');
    }

    public function foto(Request $request)
    {
        $foto = $request->user()->foto;

        abort_unless(
            $foto &&
            Str::startsWith($foto, 'profil/') &&
            Storage::disk('local')->exists($foto),
            404
        );

        return Storage::disk('local')->response(
            $foto,
            null,
            ['Cache-Control' => 'private, no-store']
        );
    }
}
