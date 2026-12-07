<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use App\Models\Genre;
use Illuminate\Http\Request;

class NovelController extends Controller
{
    public function index()
    {
        $novels = Novel::with('genre')->latest()->get();

        return view('novels.index', compact('novels'));
    }

    public function create()
    {
        $genres = Genre::all();

        return view('novels.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'judul_novel' => 'required|string|max:255',
            'nama_penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'penerbit' => 'required|string|max:255',
            'jumlah_halaman' => 'required|integer|min:1',
            'sinopsis' => 'required|string',
            'status' => 'required|string|max:255',
        ]);

        Novel::create($validated);

        return redirect()->route('novels.index')
            ->with('success', 'Novel berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $novel = Novel::with('genre')->findOrFail($id);

        return view('novels.show', compact('novel'));
    }

    public function edit(string $id)
    {
        $novel = Novel::findOrFail($id);
        $genres = Genre::all();

        return view('novels.edit', compact('novel', 'genres'));
    }

    public function update(Request $request, string $id)
    {
        $novel = Novel::findOrFail($id);

        $validated = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'judul_novel' => 'required|string|max:255',
            'nama_penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'penerbit' => 'required|string|max:255',
            'jumlah_halaman' => 'required|integer|min:1',
            'sinopsis' => 'required|string',
            'status' => 'required|string|max:255',
        ]);

        $novel->update($validated);

        return redirect()->route('novels.index')
            ->with('success', 'Novel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $novel = Novel::findOrFail($id);

        $novel->delete();

        return redirect()->route('novels.index')
            ->with('success', 'Novel berhasil dihapus.');
    }
}