<!DOCTYPE html>
<html>

<head>

<style>

body{
font-family:DejaVu Sans,sans-serif;
font-size:13px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th,td{
border:1px solid #000;
padding:8px;
}

img{
width:100%;
margin-top:15px;
}

h2{
text-align:center;
}

</style>

</head>

<body>

<h2>Statistik Posyandu</h2>

<p style="text-align:right; font-size:12px; margin-bottom:15px;">
    Tanggal Cetak :
    {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WITA
</p>

<h3>Grafik Batang</h3>

@if($barChart)
<img src="{{ $barChart }}">
@endif

<h3>Diagram Lingkaran</h3>

@if($pieChart)
<img src="{{ $pieChart }}">
@endif

<table>

<tr>
<th>Kategori</th>
<th>Jumlah</th>
</tr>

<tr>
<td>Total Balita</td>
<td>{{ $totalAnak }}</td>
</tr>

<tr>
<td>Ibu Hamil</td>
<td>{{ $totalIbuHamil }}</td>
</tr>

<tr>
<td>Penimbangan</td>
<td>{{ $totalPertumbuhan }}</td>
</tr>

<tr>
<td>Imunisasi</td>
<td>{{ $totalImunisasi }}</td>
</tr>

</table>

</body>

</html>