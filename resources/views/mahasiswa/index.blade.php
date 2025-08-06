<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f8;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        a.btn {
            padding: 10px 15px;
            background-color: #3490dc;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        table th {
            background-color: #3490dc;
            color: white;
        }
        .action-buttons a,
        .action-buttons form {
            display: inline-block;
        }
        .btn-edit {
            background-color: #f0ad4e;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
        }
        .btn-delete {
            background-color: #e3342f;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            border: none;
        }
        .success {
            color: green;
            margin: 10px 0;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Mahasiswa</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('mahasiswa.create') }}" class="btn">+ Tambah Mahasiswa</a>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($mahasiswas as $i => $m)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->nim }}</td>
                <td>{{ $m->jurusan }}</td>
                <td class="action-buttons">
                    <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn-edit">Edit</a>
                    <form method="POST" action="{{ route('mahasiswa.destroy', $m->id) }}" onsubmit="return confirm('Yakin ingin hapus?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
