@extends('app')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Daftar Penulis</h2>

    <a href="{{ route('writers.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Tambah Penulis
    </a>

    @if (session('success'))
        <p class="text-coklat-600 mt-4">{{ session('success') }}</p>
    @endif

    @if ($writers->isEmpty())
        <p class="text-red-500">Belum ada data penulis.</p>
    @else
        <div class="overflow-x-auto rounded-lg shadow">
            <table id="writerTable" class="w-full border-collapse bg-white text-sm">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="border p-3 text-center">No</th>
                        <th class="border p-3 text-left">Nama</th>
                        <th class="border p-3 text-left">Email</th>
                        <th class="border p-3 text-left">Genre Tulisan</th>
                        <th class="border p-3 text-center">Jumlah Buku</th>
                        <th class="border p-3 text-left">Novel</th>
                        <th class="border p-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($writers as $writer)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-3 text-center">{{ $loop->iteration }}</td>
                            <td class="border p-3">{{ $writer->nama }}</td>
                            <td class="border p-3">{{ $writer->email }}</td>
                            <td class="border p-3">{{ $writer->genre_tulisan }}</td>
                            <td class="border p-3 text-center">{{ $writer->jumlah_buku }}</td>
                            <td class="border p-3">{{ $writer->novel }}</td>

                            <td class="border p-3 text-center whitespace-nowrap">

                                <a href="{{ route('writers.show', $writer->id) }}"
                                    class="bg-green-600 text-white px-3 py-1 rounded">
                                    Detail
                                </a>

                                <a href="{{ route('writers.edit', $writer->id) }}"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('writers.destroy', $writer->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data penulis ini?')">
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
    @endif

    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#writerTable').DataTable();
        });
    </script>
@endsection
