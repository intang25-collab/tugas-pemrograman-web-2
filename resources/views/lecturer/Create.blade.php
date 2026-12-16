<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="my-4">
        <h3 class="fw-bold text-danger mb-3">Create Lecturer</h3>

        <form action="{{ route('lecturer.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" required>
                    <option value="">-- Select Department --</option>

                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-danger">Save</button>
            <a href="{{ route('lecturer.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</x-app>
