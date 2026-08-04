<h2>Penimbangan Balita</h2>

<p style="text-align:right; font-size:12px; margin-bottom:15px;">
    Tanggal Cetak :
    {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WITA
</p>

<table border="1"
       width="100%"
       cellpadding="5"
       cellspacing="0">

<tr>
    <th>No</th>
    <th>Nama Anak</th>
    <th>BB</th>
    <th>TB</th>
    <th>LK</th>
    <th>Tanggal</th>
</tr>

@foreach($data as $d)

<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->anak->nama }}</td>
    <td>{{ $d->berat_badan }}</td>
    <td>{{ $d->tinggi_badan }}</td>
    <td>{{ $d->lingkar_kepala }}</td>
    <td>{{ $d->tanggal }}</td>
</tr>

@endforeach

</table>