<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(): View
    {
        return view('kategori.index', [
            'kategoris' => Kategori::withCount('buku')->orderBy('id')->get()
        ]);
    }

    public function create(): View
    {
        return view('kategori.form', [
            'kategori' => new Kategori()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'max:255', 'unique:kategoris,nama'],
        ]);

        Kategori::create($data);

        return redirect()->route('kategori.index')
            ->with('status', 'Kategori ditambahkan.');
    }

    public function show(Kategori $kategori): View
    {
        return view('kategori.show', [
            'kategori' => $kategori->load('buku')
        ]);
    }

    public function edit(Kategori $kategori): View
    {
        return view('kategori.form', [
            'kategori' => $kategori
        ]);
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $request->validate([
            'nama' => [
                'required',
                'max:255',
                Rule::unique('kategoris', 'nama')->ignore($kategori->id)
            ],
        ]);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('status', 'Kategori dihapus.');
    }
}
