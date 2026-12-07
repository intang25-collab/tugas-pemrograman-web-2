@extends('app')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Detail Data Genre</h2>

    <div class="mb-4">
        <strong>Nama Genre:</strong>
        {{ $genre->nama_genre }}
    </div>

    <div class="mb-4">
        <strong>Deskripsi:</strong>
        {{ $genre->deskripsi }}
    </div>

    <div class="mb-4">
        <strong>Asal Genre:</strong>
        {{ $genre->asal_genre }}
    </div>

    <div class="mb-4">
        <strong>Status:</strong>
        {{ $genre->status }}
    </div>

    <a href="{{ route('genres.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
        Kembali
    </a>
@endsection
