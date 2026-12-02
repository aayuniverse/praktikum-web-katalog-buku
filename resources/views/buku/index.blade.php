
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

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <h2>Filter Katalog Buku</h2>

    <form method="GET" action="{{ route('buku.index') }}">
        <input
            type="text"
            name="cari"
            value="{{ $cari }}"
            placeholder="Cari judul buku..."
        >

        <select name="kategori_id">
            <option value="">Semua Kategori</option>

            @foreach ($kategoris as $kategori)
                <option
                    value="{{ $kategori->id }}"
                    {{ (string) $kategoriId === (string) $kategori->id ? 'selected' : '' }}
                >
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    @can('kelola-buku')
        <p>
            <a href="{{ route('buku.create') }}">Tambah Buku</a>
        </p>
    @endcan

    <table border="1">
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
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->kategori->nama }}</td>

                @can('kelola-buku')
                    <td>
                        <a href="{{ route('buku.edit', $buku) }}">Ubah</a>

                        <form method="POST"
                              action="{{ route('buku.destroy', $buku) }}">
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
