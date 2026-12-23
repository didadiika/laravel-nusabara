<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN GAJI</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />

</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">

  <h2 class="head">LAPORAN GAJI</h2>
  
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td width="50%">Periode:</td>
  <td width="50%">{{ $lap["bulan"]." ".$lap["tahun"] }}</td>
  </tr>
  </thead>
  </table>

  @if(count($gaji) > 0)
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td>No</td>
  <td>Tanggal</td>
  <td>Minggu Ke</td>
  <td>No Slip</td>
  <td>Pegawai</td>
  <td>Jabatan</td>
  <td>Total</td>
  </tr>
  </thead>
  <tbody>
    @php $no = 0; @endphp
    @foreach($gaji as $p)
@php $no++; @endphp
  <tr>
  <td>{{ $no }}</td>
  <td>{{ tgl_db($p->tanggal) }}</td>
  <td>{{ $p->minggu_ke }}</td>
  <td>{{ $p->no_slip }}</td>
  <td>{{ $p->nama_pegawai }}</td>
  <td>{{ $p->jabatan }}</td>
  <td align="right">{{ uang($p->total) }}</td>
  </tr>
  @php $tot[] = $p->total; @endphp
  @endforeach
  <tr>
    <td colspan="6"><strong>Total</strong></td>
    <td align="right"><strong>{{ uang(array_sum($tot)) }}</strong></td>
  </tr>
  </tbody>
</table>

@else
{!! "
<div align='center'><strong><h3>Transaksi Tidak ditemukan !</h3></strong></div>
  " !!}
  @endif

<br>
<div align="center">
<button type="button" onclick="window.print()">Cetak Halaman</button>
</div>

</div>
</body>
</html>