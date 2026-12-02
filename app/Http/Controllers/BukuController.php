<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request): View
{
    $validated = $request->validate([
        'cari' => ['nullable', 'string', 'max:100'],
        'kategori_id' => ['nullable', 'integer', 'exists:kategoris,id'],
    ]);

    $cari = trim($validated['cari'] ?? '');
    $kategoriId = $validated['kategori_id'] ?? null;

    $bukus = Buku::with('kategori')
        ->when($cari !== '', function ($query) use ($cari) {
            $query->where('judul', 'like', '%' . $cari . '%');
        })
        ->when($kategoriId, function ($query) use ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        })
        ->orderBy('id')
        ->get();

    return view('buku.index', [
        'bukus' => $bukus,
        'kategoris' => Kategori::orderBy('nama')->get(),
        'cari' => $cari,
        'kategoriId' => $kategoriId,
    ]);
}

    public function create(): View
    {
        return view('buku.form', [
            'buku' => new Buku(),
            'kategoris' => Kategori::orderBy('nama')->get()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:bukus,kode'],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        Buku::create($data);

        return redirect()->route('buku.index')
            ->with('status', 'Buku ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama')->get()
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id)
            ],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('status', 'Buku diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('status', 'Buku dihapus.');
    }
}
