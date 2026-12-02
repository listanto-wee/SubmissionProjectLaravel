<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <title>Tambah Berita</title>
</head>
<body>
    <h1>Buat Berita Baru</h1>

    <form action="{{ route('berita.store') }}" method="POST">
        @csrf
        <div>
            <label>Judul Berita</label> <br>
            <input type="text" name="judul_berita" value="{{ old('judul_berita') }}" class="nav-input">
            @error('judul_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label>Isi Berita</label> <br>
            <textarea name="isi_berita" rows="5" class="nav-input">{{ old('isi_berita') }}</textarea>
            @error('isi_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <div>
             <label>Kategori Berita</label><br> 
            <select name="kategori_berita">
                <option value="">Pilih Kategori</option>
                <option value="Politik">Politik</option>
                <option value="Ekonomi">Ekonomi</option>
                <option value="Olahraga">Olahraga</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Pendidikan">Pendidikan</option>
            </select>
            @error('kategori_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>


    <button type="submit" id="submitBtn">Simpan</button>
    <a href="{{ route('berita.index') }}">Kembali</a>
</form>
</body>
</html>

