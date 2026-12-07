@extends('app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Daftar Novel</h2>

    <a href="{{ route('novels.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">
        Tambah Novel
    </a>

    @if (session('success'))
        <p class="text-green-600 mt-4">{{ session('success') }}</p>
    @endif

    <table id="novelTable" class="w-full mt-6 border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">No</th>
                <th class="border p-2">Judul Novel</th>
                <th class="border p-2">Nama Penulis</th>
                <th class="border p-2">Genre</th>
                <th class="border p-2">Tahun Terbit</th>
                <th class="border p-2">Penerbit</th>
                <th class="border p-2">Jumlah Halaman</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($novels as $novel)
                <tr>
                    <td class="border p-2">{{ $loop->iteration }}</td>
                    <td class="border p-2">{{ $novel->judul_novel }}</td>
                    <td class="border p-2">{{ $novel->nama_penulis }}</td>
                    <td class="border p-2">{{ $novel->genre->nama_genre }}</td>
                    <td class="border p-2">{{ $novel->tahun_terbit }}</td>
                    <td class="border p-2">{{ $novel->penerbit }}</td>
                    <td class="border p-2">{{ $novel->jumlah_halaman }}</td>
                    <td class="border p-2">{{ $novel->status }}</td>

                    <td class="border p-2 text-center whitespace-nowrap">
                        <a href="{{ route('novels.show', $novel->id) }}" class="bg-green-600 text-white px-3 py-1 rounded">
                            Detail
                        </a>

                        <a href="{{ route('novels.edit', $novel->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('novels.destroy', $novel->id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Yakin ingin menghapus novel ini?')">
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

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#novelTable').DataTable();
        });
    </script>
@endsection
