<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::latest()->get();

        return view('genres.index', compact('genres'));
    }

    public function create()
    {
        return view('genres.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_genre' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'asal_genre' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        Genre::create($validated);

        return redirect()->route('genres.index')
            ->with('success', 'Genre berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $genre = Genre::findOrFail($id);

        return view('genres.show', compact('genre'));
    }

    public function edit(string $id)
    {
        $genre = Genre::findOrFail($id);

        return view('genres.edit', compact('genre'));
    }

    public function update(Request $request, string $id)
    {
        $genre = Genre::findOrFail($id);

        $validated = $request->validate([
            'nama_genre' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'asal_genre' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $genre->update($validated);

        return redirect()->route('genres.index')
            ->with('success', 'Genre berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $genre = Genre::findOrFail($id);

        $genre->delete();

        return redirect()->route('genres.index')
            ->with('success', 'Genre berhasil dihapus.');
    }
}
