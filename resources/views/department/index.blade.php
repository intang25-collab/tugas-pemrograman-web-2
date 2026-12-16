<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="container my-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('department.create') }}" class="btn btn-primary mb-3">Create Department</a>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $index => $departement)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $departement->name }}</td>
                        <td>
                            <a href="{{ route('department.edit', $departement->id) }}"
                                class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('department.destroy', $departement->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app>
