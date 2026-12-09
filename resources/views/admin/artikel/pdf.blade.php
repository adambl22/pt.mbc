<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Project</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h1>PT. MITRA BANGUN CEMERLANG</h1>
        <p>Laporan Data Project</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="35%">Nama Project</th>
                <th width="45%">Deskripsi</th>
                <th width="15%">Status Gambar</th>
            </tr>
        </thead>
        <tbody>
            {{-- ✅ PERBAIKAN: Gunakan $projects sesuai yang dikirim dari Controller --}}
            @forelse($projects as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                {{-- ✅ PERBAIKAN: Gunakan kolom 'nama_project' sesuai database --}}
                <td>{{ $item->nama_project }}</td>
                <td>{{ $item->deskripsi }}</td>
                <td class="text-center">{{ $item->gambar ? 'Ada' : 'Tidak Ada' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada data project.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>