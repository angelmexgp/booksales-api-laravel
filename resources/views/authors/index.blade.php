<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Author - Book Sales</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef5ff, #dbeafe);
            padding: 40px;
            color: #172554;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h1 { color: #1e3a8a; }

        input {
            padding: 12px;
            margin: 5px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
        }

        button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        th {
            background: #2563eb;
            color: white;
        }

        th, td {
            padding: 15px;
            border: 1px solid #dbeafe;
            text-align: left;
        }
    </style>
</head>
<body>

<div class="container">
    <nav style="margin-bottom: 25px;">
    <a href="/genres" style="margin-right: 20px; color: #2563eb;">Data Genre</a>
    <a href="/authors" style="color: #2563eb;">Data Author</a>
</nav>

    <h1>📚 Data Author</h1>
    <p>Daftar penulis buku yang tersedia</p>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <h3>Tambah Author</h3>

    <form action="/authors" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Nama Author" required>
        <input type="text" name="photo" placeholder="Nama Foto" required>
        <input type="text" name="bio" placeholder="Biografi" required>
        <button type="submit">Tambah Author</button>
    </form>

    <h3>Daftar Author</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Foto</th>
            <th>Biografi</th>
        </tr>

        @foreach($authors as $author)
        <tr>
            <td>{{ $author->id }}</td>
            <td>{{ $author->name }}</td>
            <td>{{ $author->photo }}</td>
            <td>{{ $author->bio }}</td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>