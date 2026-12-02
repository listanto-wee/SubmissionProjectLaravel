<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <title>Tambah Jurusan</title>
</head>
<body>
    <h1>Tambah Data Jurusan</h1>

    <form id="jurusanForm" action="{{ route('jurusan.store') }}" method="POST">
        @csrf
        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode" value="{{ old('kode') }}" class="nav-input">
            @error('kode')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}" class="nav-input">
            @error('nama')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Jenjang</label><br>
            <select name="jenjang"  id="jenjang">
                <option value="">Pilih Kategori</option>
                <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : ''}}>S2</option>
                <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : ''}}>S3</option>
            </select>
            @error('jenjang')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Akreditasi</label><br>
            <select name="akreditasi" id="akreditasi">
            <option value="">Pilih Kategori</option>
            <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
            <option value="Terakreditasi" {{ old('akreditasi') == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
        </select>

            @error('akreitasi')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Keterangan</label> <br>
            <textarea name="keterangan" rows="5" class="nav-input">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div><br><br>

    <button type="submit" id="submitBtn">Simpan</button>
    <a href="{{ route('jurusan.index') }}">Kembali</a>
</form>
</body>
</html>

