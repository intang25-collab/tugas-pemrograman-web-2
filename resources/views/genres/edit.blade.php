@extends('app')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Edit Data Genre</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('genres.update', $genre->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Nama Genre</label>
            <input type="text" name="nama_genre" value="{{ old('nama_genre', $genre->nama_genre) }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border p-2 rounded" required>{{ old('deskripsi', $genre->deskripsi) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Asal Genre</label>
            <input type="text" name="asal_genre" value="{{ old('asal_genre', $genre->asal_genre) }}"
                class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border p-2 rounded" required>
                <option value="Aktif" {{ old('status', $genre->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ old('status', $genre->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif
                </option>
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>

        <a href="{{ route('genres.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
            Kembali
        </a>
    </form>
@endsection
