<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Pelaku Usaha - Dinas Perindustrian dan Perdagangan Kota Kupang</title>
</head>

<body>
    <div class="p-4">
        <h1 class="text-xl font-bold mb-4">Riwayat Export PDF</h1>

        <table class="table-auto w-full border">
            <thead>
                <tr>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">File</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exports as $export)
                    <tr>
                        <td class="border p-2">{{ $export->created_at }}</td>
                        <td class="border p-2">
                            <a href="{{ Storage::url($export->file) }}" class="text-blue-600" download>Download</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="border p-2 text-center">Belum ada export</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>

</html>