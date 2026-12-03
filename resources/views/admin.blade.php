<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Book Sales</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef5ff;
            color: #172554;
            padding: 50px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            color: #1e3a8a;
            font-size: 36px;
        }

        .cards {
            display: flex;
            gap: 25px;
            margin-top: 35px;
        }

        .card {
            flex: 1;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .card h2 {
            color: #2563eb;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        a:hover {
            background: #1e40af;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Selamat datang di halaman Admin Book Sales.</p>

        <div class="cards">
            <div class="card">
                <h2>Kelola Genre</h2>
                <p>Melihat dan menambahkan data genre buku.</p>
                <a href="/genres">Buka Genre</a>
            </div>

            <div class="card">
                <h2>Kelola Author</h2>
                <p>Melihat dan menambahkan data penulis buku.</p>
                <a href="/authors">Buka Author</a>
            </div>
        </div>
    </div>
</body>
</html>