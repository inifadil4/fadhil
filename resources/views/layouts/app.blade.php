<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Camping Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success">

    <div class="container">

        <a class="navbar-brand" href="{{ route('user.alat') }}">

            🏕 Camping Rental

        </a>

        <div class="ms-auto">

            <a href="{{ route('user.alat') }}" class="btn btn-light btn-sm me-2">

                Daftar Alat

            </a>

            <a href="{{ route('riwayat') }}" class="btn btn-warning btn-sm me-2">

                Riwayat

            </a>

            <form action="{{ route('logout') }}" method="POST" class="d-inline">

                @csrf

                <button class="btn btn-danger btn-sm">

                    Logout

                </button>

            </form>

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>

</html>