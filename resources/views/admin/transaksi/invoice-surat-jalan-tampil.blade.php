<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>SURAT JALAN</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />
<style>
.grid-container {
  display: grid;
  grid-template-columns: 3fr 3fr 3fr 3fr 3fr 3fr 3fr 3fr 3fr 3fr;
  grid-template-rows: 30px 30px 30px 30px 30px 30px 30px 30px 30px 30px;
}
.grid-container > div {
  border: 1px solid black;
  text-align: center;
  font-size: 20px;
}
/* .grid {
    display: grid;
    grid-template-columns: repeat(5, lfr);
    border-top: 1px solid black;
    border-right: 1px solid black;
}

.grid > span {
    padding: 8px 4px;
    border-left: 1px solid black;
    border-bottom: 1px solid black;
} */
</style>
</head>
<style>
@media print {
input.noPrint { display: none; }
}
</style>
<body class="body">
<div id="wrapper">

<table width="100%">
<tr>
  <td align="center" colspan="2"><span style="font-size:36px;">MACTEL SRI REJEKI</span></td>
</tr>
</table>

<table class="tabel">
  <tbody>
  <tr>
  <td width="25%" style="font-size:18px;">Alamat:</td>
  <td width="25%"  style="font-size:18px;"><strong>Mejobo</strong></td>
  </tr>
  <tr>
  <td width="25%" style="font-size:20px;">No Hp:</td>
  <td width="25%"  style="font-size:20px;"><strong>085 325 019 101</strong></td>
  </tr>
</tbody>
  </table>

  <h2 class="head" style="font-size:26px;">SURAT JALAN / DO</h2>
  
  @if(count($invoice) > 0)
@foreach($invoice as $p)
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td width="25%" style="font-size:20px;">Tanggal:</td>
  <td width="25%"  style="font-size:20px;"><strong>{{ tgl_indo($p->tanggal) }}</strong></td>
  <td width="25%"  style="font-size:20px;">Pelanggan:</td>
  <td width="25%" style="font-size:20px;"><strong>{{ $p->nama_pelanggan }}</strong></td>
  </tr>
  <tr>
  <td width="25%" style="font-size:20px;">Alamat Pelanggan:</td>
  <td width="25%"  style="font-size:20px;"><strong>{{ $p->alamat }}</strong></td>
  <td width="25%"  style="font-size:20px;">No Telepon:</td>
  <td width="25%" style="font-size:20px;"><strong>{{ $p->telepon }}</strong></td>
  </tr>
  <tr>
  <td width="25%" style="font-size:20px;">No Truk:</td>
  <td width="25%"  style="font-size:20px;" colspan="3"><strong>{{ $p->no_polisi }}</strong></td>
  </tr>
  </thead>
  </table>

@if(count($barang) > 0)
  <table class="tabel" id="myTable" >
  <thead>
  <tr>
  <td style="font-size:18px;">No</td>
  <td style="font-size:18px;">Barang</td>
  <td style="font-size:18px;">Tonase (Kg)</td>
  </tr>
  </thead>
  <tbody>
  
  @php
  $b = array();
  $no = 0;
  @endphp
  @foreach($barang as $m)
@php $no++; @endphp
<tr>
  <td style="font-size:18px;">{{ $no }}</td>
  <td style="font-size:18px;">{{ $m->nama_barang }}</td>
  <td style="font-size:18px;">{{ uang($b[] = (int) $m->qty) }}</td>
  </tr>

  @endforeach
  <tr>
  <td style="font-size:20px;" colspan="2"><b>TOTAL TONASE</b></td>
  <td style="font-size:20px;"><b>{{ uang(array_sum($b))." Kg" }}</b></td>
  </tr>
  <tbody>
  </table>

  

  <table width="100%">
  <tr>
    <td style="text-align: center; width: 25%;">Penerima</td>
    <td style="text-align: center; width: 25%;">Supir (No. Truk)</td>
    <td style="text-align: center;  width: 25%;">Admin</td>
  </tr>
</table>
<br>
<br>
<br>
<table width="100%">
  <tr>
  <td style="text-align: center; width: 25%;">_____________</td>
    <td style="text-align: center; width: 25%;">_____________</td>
    <td style="text-align: center;  width: 25%;">_____________</td>
  </tr>
  <tr>
  <td style="text-align: center; width: 25%;"></td>
    <td style="text-align: center; width: 25%;"></td>
    <td style="text-align: center;  width: 25%;"></td>
  </tr>
</table>

@else
{!! "
<div align='center'><strong><h3>Transaksi Tidak ditemukan !</h3></strong></div>
  " !!}
  @endif

<br>
<div align="center">
<input type="button" onclick="window.print()" class="noPrint" value="Cetak Halaman">
<input type="button" onclick="window.close()" class="noPrint" value="Tutup">
</div>
@endforeach
@endif
</div>
</body>
</html>