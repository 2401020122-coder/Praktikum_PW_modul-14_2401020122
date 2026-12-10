<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Buku</title>
</head>
<body>

<h1>Daftar Buku</h1>

<p>
    Masuk sebagai {{ auth()->user()->name }}
    ({{ auth()->user()->role }})
</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Keluar</button>
</form>

<hr>

<h3>Filter Buku</h3>

<form method="GET" action="{{ route('buku.index') }}">
    <p>
        Cari judul:
        <input type="text" name="cari"
               value="{{ $cari }}"
               placeholder="Masukkan judul buku">
    </p>

    
<p>
    Kategori:
    <select name="kategori_id">
        <option value="">Semua</option>

        @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}"
                {{ (string)$kategoriId === (string)$kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama }}
            </option>
        @endforeach

    </select>
</p>


    <button type="submit">Terapkan</button>
</form>

<hr>

@can('kelola-buku')
    <p>
        <a href="{{ route('buku.create') }}">Tambah Buku</a>
    </p>
@endcan

@if (session('status'))
    <p>{{ session('status') }}</p>
@endif

<h3>Daftar Katalog Buku</h3>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Kode</th>
        <th>Judul</th>
        <th>Kategori</th>

        @can('kelola-buku')
            <th>Aksi</th>
        @endcan
    </tr>

    @forelse ($bukus as $buku)
        <tr>
            <td>{{ $buku->kode }}</td>

            <td>
                <a href="{{ route('buku.show', $buku) }}">
                    {{ $buku->judul }}
                </a>
            </td>

            <td>{{ $buku->kategori->nama ?? '-' }}</td>

            @can('kelola-buku')
                <td>
                    <a href="{{ route('buku.edit', $buku) }}">Ubah</a>

                    <form action="{{ route('buku.destroy', $buku) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            @endcan
        </tr>

    @empty
        <tr>
            <td colspan="{{ auth()->user()->can('kelola-buku') ? 4 : 3 }}">
                Buku tidak ditemukan.
            </td>
        </tr>
    @endforelse

</table>

</body>
</html>
