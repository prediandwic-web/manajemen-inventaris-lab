<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Inventaris Lab</title>
</head>
<body>

    <h1>Manajemen Inventaris Laboratorium</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    
@if (session('error'))
    <div style="color: red;">
        {{ session('error') }}
    </div>
@endif
    <a href="{{ route('equipment.create') }}">
        + Tambah Peralatan
    </a>

    <hr>

    <form action="{{ route('equipment.index') }}" method="GET">

        <input
            type="text"
            name="search"
            placeholder="Cari nama, kode, atau merek..."
            value="{{ request('search') }}"
        >

        <select name="category_id">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="condition">
            <option value="">Semua Kondisi</option>
            <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
            <option value="perlu servis" {{ request('condition') == 'perlu servis' ? 'selected' : '' }}>Perlu Servis</option>
            <option value="rusak" {{ request('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
        </select>

        <button type="submit">Cari / Filter</button>
        <a href="{{ route('equipment.index') }}">Reset</a>

    </form>

    <hr>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Peralatan</th>
                <th>Kategori</th>
                <th>Merek</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($equipment as $item)
                <tr>
                    <td>{{ $loop->iteration + $equipment->firstItem() - 1 }}</td>
                    <td>{{ $item->code }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ $item->brand ?? '-' }}</td>
                    <td>{{ $item->condition }}</td>
                    <td>
                        <a href="{{ route('equipment.show', $item->id) }}">Detail</a>
                        |
                        <a href="{{ route('equipment.edit', $item->id) }}">Edit</a>
                        |
                        <form action="{{ route('equipment.destroy', $item->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data peralatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div>
        {{ $equipment->links() }}
    </div>

</body>
</html>
