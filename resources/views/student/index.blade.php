<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <h3 class="fw-bold text-danger mb-3">
        Daftar Student
    </h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('student.create') }}" class="btn btn-primary mb-3">
        Create Student
    </a>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle bg-white mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>NIM</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $index => $student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->nim }}</td>
                        <td>
                            <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('student.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app>
