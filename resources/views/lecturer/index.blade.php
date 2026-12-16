<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="my-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('lecturer.create') }}" class="btn btn-primary mb-3">
            Create Lecturer
        </a>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered table-hover align-middle bg-white mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Department</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lecturers as $index => $lecturer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $lecturer->name }}</td>
                            <td>{{ $lecturer->department->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada data Lecturer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app>
