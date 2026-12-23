<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN PENJUALAN</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/print.css') }}" type="text/css" />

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
  <td width="10%" rowspan="3"></td>
  <td width="90%"><div class="kop1"><h2>MACTEL SRI REJEKI</h2></div></td>
</tr>
<tr>
  <td></td>
</tr>
</table>

  <h2 class="head" style="font-size:24px;">LAPORAN PENJUALAN</h2>
  
  <table class="tabel" id="myTable">
  <thead>
  <tr>
  <td width="50%" style="font-size:20px;">Jenis Laporan:</td>
  <td width="50%" style="font-size:20px;">{{ $jenis }}</td>
  </tr>
  <tr>
  <td width="50%" style="font-size:20px;">Periode:</td>
  <td width="50%" style="font-size:20px;">{{ $lap["dari"]." sampai ".$lap["sampai"] }}</td>
  </tr>
  <tr>
  <td width="50%" style="font-size:20px;">Pelanggan:</td>
  <td width="50%" style="font-size:20px;">{{ $pelanggan }}</td>
  </tr>
  </thead>
  </table>

  @if(count($gaji) > 0)
  <table class="tabel" id="myTable" >
  <thead>
  <tr>
  <td style="font-size:20px;">No</td>
  <td style="font-size:20px;">Tanggal</td>
  <td style="font-size:20px;">Pelanggan</td>
  <td style="font-size:20px;">Tonase</td>
  <td style="font-size:20px;">Total Invoice</td>
  <td style="font-size:20px;">Sudah Bayar</td>
  <td style="font-size:20px;">Piutang</td>
  </tr>
  </thead>
  <tbody>
    @php $no = 0; @endphp
    @foreach($gaji as $p)
@php
    $no++;  
    $s = DB::select("select sum(bayar) as bayar from invoice_bayar where id_invoice=? and deleted_at is null", [$p->id_invoice]);
    $sudah_bayar = 0;
    if(count($s) > 0){
      foreach($s as $t){
        $sudah_bayar = (int)$t->bayar;
      }
    }
    @endphp
  <tr>
  <td style="font-size:20px;">{{ $no }}</td>
  <td style="font-size:20px;">{{ tgl_db($p->tanggal) }}</td>
  <td style="font-size:20px;">{{ $p->nama_pelanggan }}</td>
  <td align="right" style="font-size:20px;">{{ uang($p->total_tonase) }}</td>
  <td align="right" style="font-size:20px;">{{ uang($p->total) }}</td>
  <td align="right" style="font-size:20px;">{{ uang($sudah_bayar) }}</td>
  <td align="right" style="font-size:20px;">{{ uang($p->total - $sudah_bayar) }}</td>
  </tr>
  @php
  $ber[] = $p->total;
  $ton [] = $p->total_tonase;
  $sud [] = $sudah_bayar;
  $piu [] = $p->total - $sudah_bayar;
  @endphp
  @endforeach
  <tr>
    <td colspan="3" style="font-size:20px;"><strong>Total</strong></td>
    <td align="right" style="font-size:20px;"><strong>{{ uang(array_sum($ton)) }}</strong></td>
    <td align="right" style="font-size:20px;"><strong>{{ uang(array_sum($ber)) }}</strong></td>
    <td align="right" style="font-size:20px;"><strong>{{ uang(array_sum($sud)) }}</strong></td>
    <td align="right" style="font-size:20px;"><strong>{{ uang(array_sum($piu)) }}</strong></td>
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
<input type="button" onclick="window.print()" class="noPrint" value="Cetak Halaman">
<input type="button" onclick="window.close()" class="noPrint" value="Tutup">
</div>

</div>
</body>
</html>