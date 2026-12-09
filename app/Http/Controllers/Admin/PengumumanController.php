<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $pengumuman = Pengumuman::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('isi', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, ['draft', 'published']),
                fn($query) => $query->where('status', $status)
            )
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalPengumuman = Pengumuman::count();

        $totalPublished = Pengumuman::where(
            'status', 'published'
        )->count();

        $totalDraft = Pengumuman::where(
            'status', 'draft'
        )->count();

        return view('admin.pengumuman.index', compact(
            'pengumuman',
            'search',
            'status',
            'totalPengumuman',
            'totalPublished',
            'totalDraft'
        ));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $data['user_id'] = $request->user()->id;

        $data['published_at'] =
            $data['status'] === 'published'
                ? now()
                : null;

        Pengumuman::create($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function show(Pengumuman $pengumuman)
    {
        $pengumuman->load('user');

        return view(
            'admin.pengumuman.show',
            compact('pengumuman')
        );
    }

    public function edit(Pengumuman $pengumuman)
    {
        $pengumuman->load('user');

        return view(
            'admin.pengumuman.edit',
            compact('pengumuman')
        );
    }

    public function update(
        Request $request,
        Pengumuman $pengumuman
    ) {
        $data = $this->validateData($request);

        if ($data['status'] === 'published') {
            $data['published_at'] =
                $pengumuman->published_at ?? now();
        } else {
            $data['published_at'] = null;
        }

        $pengumuman->update($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'judul' => [
                'required',
                'string',
                'max:255'
            ],
            'isi' => [
                'required',
                'string',
                'max:10000'
            ],
            'status' => [
                'required',
                'in:draft,published'
            ],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'isi.max' => 'Isi pengumuman maksimal 10000 karakter.',
            'status.required' => 'Status pengumuman wajib dipilih.',
            'status.in' => 'Status pengumuman tidak valid.',
        ]);
    }
}
