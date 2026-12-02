<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
        <title>Tambah Matakuliah</title>
       

</head>
<body>
    <h1>Tambah Data Matakuliah</h1>

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf
        <div>
            <label>Kode Matakuliah</label>
            <input class="invalid:border-pink-500 invalid:text-pink-600 focus:border-sky-500 focus:outline focus:outline-sky-500 focus:invalid:border-pink-500 focus:invalid:outline-pink-500 disabled:border-gray-200 disabled:bg-gray-50 disabled:text-gray-500 disabled:shadow-none dark:disabled:border-gray-700 dark:disabled:bg-gray-800/20 ..." type="text" name="kode_matakuliah" value="{{ old('kode_matakuliah') }}">
            @error('kode_matakuliah')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label>Nama Matakuliah</label>
            <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah') }}">
            @error('nama_matakuliah')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>SKS</label>
            <input type="text" name="sks" value="{{ old('sks') }}">
            @error('sks')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

    <button class="bg-violet-500 hover:bg-violet-600 focus:outline-2 focus:outline-offset-2 focus:outline-violet-500 active:bg-violet-700 ..." type="submit" id="submitBtn">Simpan</button>
    <a href="{{ route('matakuliah.index') }}">Kembali</a>
</form>
</body>
</html>

