<!DOCTYPE html>
<html>
<head>
    <title>Laporan Imunisasi</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width:100%;
            border-collapse: collapse;
        }

        th, td {
            border:1px solid black;
            padding:6px;
        }

        h2 {
            text-align:center;
        }
    </style>
</head>
<body>

<h2>Laporan Imunisasi Posyandu</h2>

<p style="text-align:right; font-size:12px; margin-bottom:15px;">
    Tanggal Cetak :
    {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WITA
</p>

<table>

    <thead>
        <tr>
            <th>No</th>
            <th>Nama Anak</th>
            <th>Jenis Imunisasi</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $i => $d)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $d->anak->nama ?? '-' }}</td>
            <td>{{ $d->jenis_imunisasi }}</td>
            <td>{{ $d->tanggal }}</td>
        </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>