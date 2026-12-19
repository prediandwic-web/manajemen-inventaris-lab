
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peralatan</title>
</head>
<body>

    <h1>Detail Peralatan Laboratorium</h1>

    <a href="{{ route('equipment.index') }}">Kembali</a>
    <a href="{{ route('equipment.edit', $equipment->id) }}">Edit Peralatan</a>

    <hr>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Kode Peralatan</th>
            <td>{{ $equipment->code }}</td>
        </tr>
        <tr>
            <th>Nama Peralatan</th>
            <td>{{ $equipment->name }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $equipment->category->name }}</td>
        </tr>
        <tr>
            <th>Merek</th>
            <td>{{ $equipment->brand ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kondisi</th>
            <td>{{ ucfirst($equipment->condition) }}</td>
        </tr>
        <tr>
            <th>Tanggal Dibuat</th>
            <td>{{ $equipment->created_at->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

</body>
</html>
