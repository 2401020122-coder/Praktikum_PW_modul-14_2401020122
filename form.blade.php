<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</title>
</head>
<body>

<h1>{{ $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori' }}</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST"
      action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}">

    @csrf

    @if ($kategori->exists)
        @method('PUT')
    @endif

    <p>
        <label>Nama Kategori</label><br>
        <input type="text"
               name="nama"
               value="{{ old('nama', $kategori->nama) }}"
               required>
    </p>

    <button type="submit">
        {{ $kategori->exists ? 'Simpan Perubahan' : 'Tambah Kategori' }}
    </button>

    <a href="{{ route('kategori.index') }}">Kembali</a>

</form>

</body>
</html>
