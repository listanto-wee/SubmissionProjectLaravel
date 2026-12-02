<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>
    <form action="{{ route('jurusan.update',
        $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode"
                value="{{ old('kode',
                $jurusan->kode) }}">
            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama"
                value="{{ old('nama',
                $jurusan->nama) }}">
            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Jenjang</label><br>
            <select name="jenjang"  id="jenjang">
                <option value="">Pilih Kategori</option>
                <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ old('jenjang' , $jurusan->jenjang) == 'S2' ? 'selected' : ''}}>S2</option>
                <option value="S3" {{ old('jenjang' , $jurusan->jenjang) == 'S3' ? 'selected' : ''}}>S3</option>
            </select>
            @error('jenjang')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Akreditasi</label><br>
            <select name="akreditasi" id="akreditasi">
            <option value="">Pilih Kategori</option>
            <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
            <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
        </select>
            @error('akreitasi')
                <p>{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Keterangan</label> <br>
            <textarea name="keterangan" rows="5" class="nav-input">{{ old('keterangan' , $jurusan->keterangan) }}</textarea>
            @error('keterangan')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>