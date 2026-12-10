<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Buku</title>
</head>
<body>

<h1>Detail Buku</h1>

<p>
    <strong>Kode Buku:</strong>
    {{ $buku->kode }}
</p>

<p>
    <strong>Judul Buku:</strong>
    {{ $buku->judul }}
</p>

<p>
    <strong>Kategori:</strong>
    {{ $buku->kategori->nama ?? '-' }}
</p>

<p>
    <a href="{{ route('buku.index') }}">Kembali ke Daftar Buku</a>
</p>

@can('kelola-buku')
    <p>
        <a href="{{ route('buku.edit', $buku) }}">Ubah Buku</a>
    </p>
@endcan

</body>
</html>
