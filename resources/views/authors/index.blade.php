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

    <div id="editForm" style="display:none; margin-bottom:20px;">
    <h3>Edit Author</h3>

    <form id="formEdit" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" id="editName"
            placeholder="Nama Author" required>

        <input type="text" name="photo" id="editPhoto"
            placeholder="Photo Author" required>

        <textarea name="bio" id="editBio"
            placeholder="Bio Author" required></textarea>

        <button type="submit">Simpan Perubahan</button>
        <button type="button" onclick="closeEdit()">Batal</button>
    </form>
</div>

    <h3>Daftar Author</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Foto</th>
            <th>Biografi</th>
            <th>Aksi</th>
        </tr>

        @foreach($authors as $author)
        <tr>
    <td>{{ $author->id }}</td>
    <td>{{ $author->name }}</td>
    <td>{{ $author->photo }}</td>
    <td>{{ $author->bio }}</td>
    <td>
        <button type="button"
            onclick="editAuthor({{ $author->id }}, this)"
            data-name="{{ $author->name }}"
            data-photo="{{ $author->photo }}"
            data-bio="{{ $author->bio }}">
            Edit
        </button>

        <form action="/authors/{{ $author->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')

            <button type="submit"
                onclick="return confirm('Yakin ingin menghapus author ini?')">
                Hapus
            </button>
        </form>
    </td>
</tr>
        @endforeach
    </table>
</div>
<script>
    function editAuthor(id, button) {
        document.getElementById('editForm').style.display = 'block';

        document.getElementById('formEdit').action = '/authors/' + id;

        document.getElementById('editName').value = button.dataset.name;
        document.getElementById('editPhoto').value = button.dataset.photo;
        document.getElementById('editBio').value = button.dataset.bio;
    }

    function closeEdit() {
        document.getElementById('editForm').style.display = 'none';
    }
</script>
</body>
</html>