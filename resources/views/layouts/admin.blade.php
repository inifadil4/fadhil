<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Camping Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f5f5;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#198754;
            position:fixed;
            color:white;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:12px 20px;
        }

        .sidebar a:hover{
            background:#157347;
        }

        .content{
            margin-left:250px;
            padding:30px;
        }
    </style>

</head>
<body>

<div class="sidebar">

    <h3 class="text-center mt-4">
        CAMP RENTAL
    </h3>

    <hr>

    <a href="/admin/dashboard">🏠 Dashboard</a>

    <a href="{{ route('kategori.index') }}">
        📂 Kategori
    </a>

    <a href="{{ route('alat.index') }}">
        🏕 Alat Camping
    </a>

    <a href="#">
        📋 Penyewaan
    </a>

    <a href="#">
        📦 Pengembalian
    </a>

    <a href="#">
        📊 Laporan
    </a>

</div>

<div class="content">

    @yield('content')

</div>

</body>
</html>