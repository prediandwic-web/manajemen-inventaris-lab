<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peralatan</title>
</head>
<body>

    <h1>Edit Peralatan Laboratorium</h1>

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

    <form action="{{ route('equipment.update', $equipment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kategori:</label><br>
        <select name="category_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $equipment->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br><br>

        <label>Kode Peralatan:</label><br>
        <input type="text" name="code"
            value="{{ old('code', $equipment->code) }}">
        @error('code')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br><br>

        <label>Nama Peralatan:</label><br>
        <input type="text" name="name"
            value="{{ old('name', $equipment->name) }}">
        @error('name')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br><br>

        <label>Merek:</label><br>
        <input type="text" name="brand"
            value="{{ old('brand', $equipment->brand) }}">
        @error('brand')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br><br>

        <label>Kondisi:</label><br>
        <select name="condition">
            <option value="">-- Pilih Kondisi --</option>
            @foreach (['baik', 'perlu servis', 'rusak'] as $condition)
                <option value="{{ $condition }}"
                    {{ old('condition', $equipment->condition) == $condition ? 'selected' : '' }}>
                    {{ ucfirst($condition) }}
                </option>
            @endforeach
        </select>
        @error('condition')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>

</body>
</html>
