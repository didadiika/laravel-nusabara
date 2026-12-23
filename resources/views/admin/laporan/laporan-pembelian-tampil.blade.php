<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN PEMBELIAN</title>
<style>
  body { font-family: Calibri, Arial, sans-serif; font-size: 12px; margin: 15px; }
  h2 { margin: 0; text-align: center; font-size: 18px; }
  h3 { margin: 2px 0 10px; text-align: center; font-size: 14px; font-weight: normal; }
  table.lap { border-collapse: collapse; width: 100%; margin-top: 8px; }
  table.lap th, table.lap td { border: 1px solid #000; padding: 3px 5px; }
  table.lap th { background: #f2f2f2; }
  td.num { text-align: right; white-space: nowrap; }
  tr.total td { font-weight: bold; background: #e2efda; }
  .noPrint { margin-bottom: 8px; }
  @media print { .noPrint { display: none; } @page { size: landscape; margin: 10mm; } body { margin: 0; } }
</style>
</head>
<body>
<div class="noPrint"><button onclick="window.print()">&#128424; Cetak</button> <button onclick="window.close()">Tutup</button></div>

<h2>{{ strtoupper(config('app.name')) }}</h2>
<h3>LAPORAN PEMBELIAN</h3>
<table>
@foreach($filter as $k => $v)<tr><td>{{ $k }}</td><td>: <b>{{ $v }}</b></td></tr>
@endforeach
</table>

<table class="lap">
  <tr>
    <th>No</th><th>Tanggal</th><th>No Nota</th><th>Pemasok</th><th>Status</th><th>Karung</th><th>Kg</th>
    <th>Total Beli</th><th>Biaya</th><th>Sudah Dibayar</th><th>Sisa Hutang</th>
  </tr>
@php
$no = 0; $t = array_fill(0, 6, 0);
if(count($pembelian) == 0){ echo '<tr><td colspan="11" align="center">Tidak ada data.</td></tr>'; }
@endphp
@foreach($pembelian as $p)
@php
    $no++;
    $sisa = $p->total_beli - $p->total_bayar;
    $t[0] += $p->total_bags; $t[1] += $p->total_kg; $t[2] += $p->total_beli; $t[3] += $p->total_biaya; $t[4] += $p->total_bayar; $t[5] += $sisa;
    $tgl = $p->date ? $p->date : $p->created_at;
    @endphp
  <tr>
    <td align="center">{{ $no }}</td>
    <td>{{ date('d-m-Y', strtotime($tgl)) }}</td>
    <td>{{ $p->purchase_uid }}</td>
    <td>{{ $p->supplier_name }}</td>
    <td>{{ $p->status == 'Done' ? 'Selesai' : 'Proses' }}</td>
    <td class="num">{{ angka_id($p->total_bags) }}</td>
    <td class="num">{{ angka_id($p->total_kg) }}</td>
    <td class="num">{{ uang($p->total_beli) }}</td>
    <td class="num">{{ uang($p->total_biaya) }}</td>
    <td class="num">{{ uang($p->total_bayar) }}</td>
    <td class="num"><b>{{ angka_kurung($sisa) }}</b></td>
  </tr>
@endforeach
  <tr class="total">
    <td colspan="5">TOTAL</td>
    <td class="num">{{ angka_id($t[0]) }}</td>
    <td class="num">{{ angka_id($t[1]) }}</td>
    <td class="num">{{ uang($t[2]) }}</td>
    <td class="num">{{ uang($t[3]) }}</td>
    <td class="num">{{ uang($t[4]) }}</td>
    <td class="num">{{ angka_kurung($t[5]) }}</td>
  </tr>
</table>
<p style="font-size:10px;color:#555">Sisa Hutang = Total Beli &minus; Sudah Dibayar (angka dalam kurung = kelebihan bayar / uang muka).
Biaya (bongkar muat, ekspedisi, dll.) ditampilkan terpisah. Dicetak: {{ date('d-m-Y H:i') }}</p>
</body>
</html>
