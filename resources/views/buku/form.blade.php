
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</title>
</head>
<body>
    <h1>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h1>

    <form action="{{ $buku->exists ? route('buku.update', $buku->id) : route('buku.store') }}"
          method="POST">
        @csrf

        @if ($buku->exists)
            @method('PUT')
        @endif

        <p>
            Kode Buku:
            <input type="text" name="kode" value="{{ old('kode', $buku->kode) }}">
            @error('kode')
                <br>{{ $message }}
            @enderror
        </p>

        <p>
            Judul:
            <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}">
            @error('judul')
                <br>{{ $message }}
            @enderror
        </p>

        <p>
            Kategori:
            <select name="kategori_id">
                <option value="">-- Pilih Kategori --</option>

                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>

            @error('kategori_id')
                <br>{{ $message }}
            @enderror
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}">Batal</a>
    </form>
</body>
</html>
