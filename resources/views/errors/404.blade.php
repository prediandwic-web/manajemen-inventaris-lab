php artisan serve<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            text-align: center;
            padding: 100px 20px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 40px;
            border-radius: 10px;
        }

        h1 {
            font-size: 80px;
            color: #dc3545;
            margin: 0;
        }

        h2 {
            color: #333;
        }

        p {
            color: #666;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>404</h1>

        <h2>Halaman Tidak Ditemukan</h2>

        <p>Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindahkan.</p>

        <a href="{{ route('equipment.index') }}">
            Kembali ke Halaman Inventaris
        </a>
    </div>

</body>
</html>
