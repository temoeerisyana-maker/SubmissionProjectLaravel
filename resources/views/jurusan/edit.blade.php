<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Kode Jurusan</label>
            <input type="text" name="code"
                value="{{ old('code', $jurusan->code) }}">

            @error('code')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Nama Jurusan</label>
            <input type="text" name="nama"
                value="{{ old('nama', $jurusan->nama) }}">

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">
            Simpan Perubahan
        </button>

        <a href="{{ route('jurusan.index') }}">
            Batal
        </a>
    </form>
</body>
</html>