<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>HISTORY PEMBAYARAN</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print-modal.css') }}" type="text/css" />
</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">

  
  @if(count($pembayaran) > 0)
@if(count($invoice) > 0)
@foreach($invoice as $p)
  
  <h2 class="head" style="font-size:26px;">HISTORY PEMBAYARAN</h2>
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td>Tanggal:</td>
  <td><strong>{{ tgl_indo($p->tanggal) }}</strong></td>
  <td>Pelanggan:</td>
  <td><strong>{{ $p->nama_pelanggan }}</strong></td>
  </tr>
  <tr>
  <td>Alamat Pelanggan:</td>
  <td><strong>{{ $p->alamat }}</strong></td>
  <td>No Telepon:</td>
  <td><strong>{{ $p->telepon }}</strong></td>
  </tr>
  </thead>
  </table>

@endforeach
  <table class="tabel" id="myTable" >
  <thead>
  <tr>
  <td>Tanggal</td>
  <td>Nominal</td>
  </tr>
  </thead>
  <tbody>
  
  @php
  $b = array();
  $no = 0;
  @endphp
  @foreach($pembayaran as $m)
@php $no++; @endphp
<tr>
  <td>{{ tgl_indo($m->tanggal) }}</td>
  <td>{{ uang($b[] = (int) $m->bayar) }}</td>
  </tr>

  @endforeach
  <tr>
  <td><b>TOTAL PEMBAYARAN</b></td>
  <td><b>{{ uang(array_sum($b)) }}</b></td>
  </tr>
  <tbody>
  </table>


@endif
@else
{!! "
<div align='center'><strong><h3>Belum Ada Pembayaran !</h3></strong></div>
  " !!}
  @endif



</div>
</body>
</html>