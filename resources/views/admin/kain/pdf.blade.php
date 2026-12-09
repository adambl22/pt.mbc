<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kain</title>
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
        <p>Laporan Data Kain</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="25%">Nama Kain</th>
                <th width="55%">Deskripsi</th>
                <th width="15%">Status Gambar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kains as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->nama_kain }}</td>
                <td>{{ $item->deskripsi }}</td>
                <td class="text-center">{{ $item->gambar ? 'Ada' : 'Tidak Ada' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>