
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peralatan</title>
</head>
<body>

    <h1>Tambah Peralatan Laboratorium</h1>

    <a href="{{ route('equipment.index') }}">Kembali</a>

    <hr>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipment.store') }}" method="POST">
        @csrf

        <p>
            <label>Kategori:</label><br>
            <select name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Kode Peralatan:</label><br>
            <input type="text" name="code"
                value="{{ old('code') }}"
                maxlength="255">
            @error('code')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Nama Peralatan:</label><br>
            <input type="text" name="name"
                value="{{ old('name') }}"
                maxlength="255">
            @error('name')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Merek:</label><br>
            <input type="text" name="brand"
                value="{{ old('brand') }}"
                maxlength="255">
            @error('brand')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Kondisi:</label><br>
            <select name="condition">
                <option value="">-- Pilih Kondisi --</option>
                <option value="baik" {{ old('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                <option value="perlu servis" {{ old('condition') == 'perlu servis' ? 'selected' : '' }}>Perlu Servis</option>
                <option value="rusak" {{ old('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
            @error('condition')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Simpan Peralatan</button>
    </form>

</body>
</html>
