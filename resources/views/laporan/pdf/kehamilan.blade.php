<!DOCTYPE html>
<html>
<head>
<style>
body{
    font-family:sans-serif;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid black;
    padding:6px;
}
</style>
</head>
<body>

<h2>Laporan Data Ibu Hamil</h2>

<p style="text-align:right; font-size:12px; margin-bottom:15px;">
    Tanggal Cetak :
    {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WITA
</p>

<table>

<tr>
    <th>No</th>
    <th>Nama Ibu</th>
    <th>HPHT</th>
    <th>HPL</th>
    <th>Status</th>
</tr>

@foreach($data as $i=>$d)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $d->user->name }}</td>
    <td>{{ $d->hpht }}</td>
    <td>{{ $d->hpl }}</td>
    <td>{{ $d->status }}</td>
</tr>
@endforeach

</table>

</body>
</html>