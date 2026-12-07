@extends('app')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Edit Data Novel</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('novels.update', $novel->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Genre</label>
            <select name="genre_id" class="w-full border p-2 rounded" required>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}"
                        {{ old('genre_id', $novel->genre_id) == $genre->id ? 'selected' : '' }}>
                        {{ $genre->nama_genre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Judul Novel</label>
            <input type="text" name="judul_novel" value="{{ old('judul_novel', $novel->judul_novel) }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Nama Penulis</label>
            <input type="text" name="nama_penulis" value="{{ old('nama_penulis', $novel->nama_penulis) }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $novel->tahun_terbit) }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Penerbit</label>
            <input type="text" name="penerbit" value="{{ old('penerbit', $novel->penerbit) }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Jumlah Halaman</label>
            <input type="number" name="jumlah_halaman" value="{{ old('jumlah_halaman', $novel->jumlah_halaman) }}"
                min="1" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Sinopsis</label>
            <textarea name="sinopsis" class="w-full border p-2 rounded" required>{{ old('sinopsis', $novel->sinopsis) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border p-2 rounded" required>
                <option value="Tersedia" {{ old('status', $novel->status) == 'Tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>
                <option value="Tidak Tersedia" {{ old('status', $novel->status) == 'Tidak Tersedia' ? 'selected' : '' }}>
                    Tidak Tersedia
                </option>
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>

        <a href="{{ route('novels.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
            Kembali
        </a>
    </form>
@endsection
