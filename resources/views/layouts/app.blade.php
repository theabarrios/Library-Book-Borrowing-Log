<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="mb-4">
        <nav class="navbar navbar-expand navbar-dark bg-dark">
            <ul class="navbar-nav container justify-content-start">
                <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Books</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('borrowings.create') }}">Borrow a Book</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('borrowings.index') }}">Borrowing Log</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <p class="alert alert-success" role="alert">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="alert alert-danger" role="alert">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>