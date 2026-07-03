<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Levenia Cosmetic</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8f9fa;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            background:#ff69b4;
        }

        .sidebar h3{
            color:white;
            font-weight:bold;
            text-align:center;
            padding:20px 0;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:12px 20px;
        }

        .sidebar a:hover{
            background:#ff1493;
        }

        .content{
            flex:1;
            padding:30px;
        }
    </style>

</head>
<body>

<div class="d-flex">

    <div class="sidebar">

        <h3>💄 Levenia</h3>

        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>

        <a href="{{ route('kategori.index') }}">📁 Kategori</a>

        <a href="{{ route('produk.index') }}">💄 Produk</a>

        <a href="#">🛒 Penjualan</a>

        <a href="/profile">👤 Profil</a>

    </div>

    <div class="content">

        @yield('content')

    </div>

</div>

</body>
</html>