<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | UNITAMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="{{ route('student.index') }}">
                UNITAMA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNavAltMarkup">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="{{ route('student.index') }}">Student</a>
                    <a class="nav-link" href="{{ route('department.index') }}">Departemen</a>
                    <a class="nav-link" href="{{ route('lecturer.index') }}">Lecturer</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-danger-subtle py-5 text-center">
        <div class="container">
            <h1 class="fw-bold text-danger mb-2">{{ $title }}</h1>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container py-4">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-danger text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; 2026 UNITAMA. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
