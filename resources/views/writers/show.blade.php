@extends('app')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Detail Data Penulis</h2>

    <div class="mb-4">
        <strong>Nama:</strong> {{ $writer->nama }}
    </div>

    <div class="mb-4">
        <strong>Email:</strong> {{ $writer->email }}
    </div>

    <div class="mb-4">
        <strong>Genre Tulisan:</strong> {{ $writer->genre_tulisan }}
    </div>

    <div class="mb-4">
        <strong>Jumlah Buku:</strong> {{ $writer->jumlah_buku }}
    </div>

    <div class="mb-4">
        <strong>Novel:</strong> {{ $writer->novel }}
    </div>

    <a href="{{ route('writers.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
        Kembali
    </a>
@endsection
