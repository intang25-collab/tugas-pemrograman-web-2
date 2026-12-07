@extends('app')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Detail Data Novel</h2>

    <div class="mb-4">
        <strong>Judul Novel:</strong>
        {{ $novel->judul_novel }}
    </div>

    <div class="mb-4">
        <strong>Nama Penulis:</strong>
        {{ $novel->nama_penulis }}
    </div>

    <div class="mb-4">
        <strong>Genre:</strong>
        {{ $novel->genre->nama_genre }}
    </div>

    <div class="mb-4">
        <strong>Tahun Terbit:</strong>
        {{ $novel->tahun_terbit }}
    </div>

    <div class="mb-4">
        <strong>Penerbit:</strong>
        {{ $novel->penerbit }}
    </div>

    <div class="mb-4">
        <strong>Jumlah Halaman:</strong>
        {{ $novel->jumlah_halaman }}
    </div>

    <div class="mb-4">
        <strong>Sinopsis:</strong>
        {{ $novel->sinopsis }}
    </div>

    <div class="mb-4">
        <strong>Status:</strong>
        {{ $novel->status }}
    </div>

    <a href="{{ route('novels.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
        Kembali
    </a>
@endsection
