<!DOCTYPE html>
<html>
<head>
<style>
body{
    font-family:sans-serif;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid black;
    padding:8px;
}
</style>
</head>
<body>

<h2 align="center">
    Statistik Posyandu
</h2>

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