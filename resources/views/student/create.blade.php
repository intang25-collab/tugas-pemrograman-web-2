<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <form action="{{ route('student.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
            @error('name')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nim" class="form-label">Nim</label>
            <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim') }}">
            @error('nim')
                <div class="text-danger">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <a href="{{ route('student.index') }}" class="btn btn-warning">Back</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</x-app>
