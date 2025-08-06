<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f8;
            padding: 20px;
        }
        .container {
            width: 40%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 8px 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            background-color: #3490dc;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
        }
        .back-link a {
            color: #3490dc;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>{{ isset($mahasiswa) ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</h2>

    <form method="POST" action="{{ isset($mahasiswa) ? route('mahasiswa.update', $mahasiswa->id) : route('mahasiswa.store') }}">
        @csrf
        @if(isset($mahasiswa))
            @method('PUT')
        @endif

        <label>Nama</label>
        <input type="text" name="nama" value="{{ $mahasiswa->nama ?? '' }}" required>

        <label>NIM</label>
        <input type="text" name="nim" value="{{ $mahasiswa->nim ?? '' }}" required>

        <label>Jurusan</label>
        <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan ?? '' }}" required>

        <button type="submit" class="btn">Simpan</button>
    </form>

    <div class="back-link">
        <a href="{{ route('mahasiswa.index') }}"><< Kembali ke daftar</a>
    </div>
</div>
</body>
</html>
