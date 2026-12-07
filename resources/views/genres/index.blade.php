@extends('app')

@section('content')
    <div class="container mx-auto p-6">

        <h2 class="text-2xl font-bold mb-4">Daftar Genre</h2>

        <a href="{{ route('genres.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">
            Tambah Genre
        </a>

        @if (session('success'))
            <p class="text-green-600 mt-4">{{ session('success') }}</p>
        @endif

        <table id="genreTable" class="w-full mt-6 border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">No</th>
                    <th class="border p-2">Nama Genre</th>
                    <th class="border p-2">Deskripsi</th>
                    <th class="border p-2">Asal Genre</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($genres as $genre)
                    <tr>
                        <td class="border p-2">{{ $loop->iteration }}</td>
                        <td class="border p-2">{{ $genre->nama_genre }}</td>
                        <td class="border p-2">{{ $genre->deskripsi }}</td>
                        <td class="border p-2">{{ $genre->asal_genre }}</td>
                        <td class="border p-2">{{ $genre->status }}</td>

                        <td class="border p-2 text-center whitespace-nowrap">
                            <a href="{{ route('genres.show', $genre->id) }}"
                                class="bg-green-600 text-white px-3 py-1 rounded">
                                Detail
                            </a>

                            <a href="{{ route('genres.edit', $genre->id) }}"
                                class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </a>

                            <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus genre ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#genreTable').DataTable();
        });
    </script>
@endsection
