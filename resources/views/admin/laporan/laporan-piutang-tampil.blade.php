<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN PIUTANG PABRIK</title>
<style>
  body { font-family: Calibri, Arial, sans-serif; font-size: 12px; margin: 15px; }
  h2 { margin: 0; text-align: center; font-size: 18px; }
  h3 { margin: 2px 0 10px; text-align: center; font-size: 14px; font-weight: normal; }
  h4 { margin: 16px 0 4px; font-size: 13px; }
  table.lap { border-collapse: collapse; width: 100%; }
  table.lap th, table.lap td { border: 1px solid #000; padding: 3px 5px; }
  table.lap th { background: #f2f2f2; }
  td.num { text-align: right; white-space: nowrap; }
  tr.sub td { font-weight: bold; background: #fafafa; }
  tr.total td { font-weight: bold; background: #e2efda; }
  .noPrint { margin-bottom: 8px; }
  @media print { .noPrint { display: none; } @page { size: portrait; margin: 10mm; } body { margin: 0; } }
</style>
</head>
<body>
<div class="noPrint"><button onclick="window.print()">&#128424; Cetak</button> <button onclick="window.close()">Tutup</button></div>

<h2>{{ strtoupper(config('app.name')) }}</h2>
<h3>LAPORAN PIUTANG PABRIK</h3>
<table>
  <tr><td>Pabrik</td><td>: <b>{{ $pabrik }}</b></td></tr>
  <tr><td>Pengiriman s/d</td><td>: <b>{{ tgl_indo($per_tanggal) }}</b></td></tr>
</table>

<h4>A. Tagihan belum lunas</h4>
<table class="lap">
  <tr>
    <th>No</th><th>Tgl Kirim</th><th>No Nota</th><th>Pabrik</th><th>Timbangan Netto (kg)</th>
    <th>Pembayaran Pabrik Netto</th><th>Sudah Dibayar</th><th>Sisa Piutang</th><th>Umur (hari)</th>
  </tr>
@php
$no = 0; $tot = array(0,0,0); $sub = array(0,0,0); $prev = NULL;
if(count($piutang) == 0){ echo '<tr><td colspan="9" align="center">Tidak ada piutang.</td></tr>'; }
@endphp
@foreach($piutang as $i => $p)
@php
    if($prev !== NULL && $prev != $p->customer_id && $pabrik == "Semua Pabrik"){
        echo '<tr class="sub"><td colspan="5">Subtotal</td><td class="num">'.uang($sub[0]).'</td><td class="num">'.uang($sub[1]).'</td><td class="num">'.uang($sub[2]).'</td><td></td></tr>';
        $sub = array(0,0,0);
    }
    $no++;
    $sisa = $p->net_payment - $p->total_payments;
    $umur = $p->date ? floor((strtotime($per_tanggal) - strtotime($p->date)) / 86400) : '-';
    $sub[0] += $p->net_payment; $sub[1] += $p->total_payments; $sub[2] += $sisa;
    $tot[0] += $p->net_payment; $tot[1] += $p->total_payments; $tot[2] += $sisa;
    $prev = $p->customer_id;
    @endphp
  <tr>
    <td align="center">{{ $no }}</td>
    <td>{{ $p->date ? date('d-m-Y', strtotime($p->date)) : '-' }}</td>
    <td>{{ $p->sale_uid }}</td>
    <td>{{ $p->customer_name }}</td>
    <td class="num">{{ angka_id($p->netto_weight) }}</td>
    <td class="num">{{ uang($p->net_payment) }}</td>
    <td class="num">{{ uang($p->total_payments) }}</td>
    <td class="num"><b>{{ uang($sisa) }}</b></td>
    <td align="center">{{ $umur }}</td>
  </tr>
@endforeach
@php
if($no > 0 && $pabrik == "Semua Pabrik"){
    echo '<tr class="sub"><td colspan="5">Subtotal</td><td class="num">'.uang($sub[0]).'</td><td class="num">'.uang($sub[1]).'</td><td class="num">'.uang($sub[2]).'</td><td></td></tr>';
}
@endphp
  <tr class="total">
    <td colspan="5">TOTAL PIUTANG</td>
    <td class="num">{{ uang($tot[0]) }}</td>
    <td class="num">{{ uang($tot[1]) }}</td>
    <td class="num">{{ uang($tot[2]) }}</td>
    <td></td>
  </tr>
</table>

<h4>B. Pengiriman belum ditimbang pabrik (tagihan belum bisa dihitung)</h4>
<table class="lap">
  <tr><th>No</th><th>Tgl Kirim</th><th>No Nota</th><th>Pabrik</th><th>Karung</th><th>Kg Dikirim</th><th>Total Pengeluaran</th></tr>
@php
$no = 0; $kg = 0; $keluar = 0;
if(count($belum) == 0){ echo '<tr><td colspan="7" align="center">Tidak ada.</td></tr>'; }
@endphp
@foreach($belum as $b)
@php $no++; $kg += $b->total_kg; $keluar += $b->total_expense; @endphp
  <tr>
    <td align="center">{{ $no }}</td>
    <td>{{ $b->date ? date('d-m-Y', strtotime($b->date)) : '-' }}</td>
    <td>{{ $b->sale_uid }}</td>
    <td>{{ $b->customer_name }}</td>
    <td class="num">{{ angka_id($b->total_bags) }}</td>
    <td class="num">{{ angka_id($b->total_kg) }}</td>
    <td class="num">{{ uang($b->total_expense) }}</td>
  </tr>
@endforeach
  <tr class="total"><td colspan="5">TOTAL</td><td class="num">{{ angka_id($kg) }}</td><td class="num">{{ uang($keluar) }}</td></tr>
</table>

<p style="font-size:10px;color:#555">Dicetak: {{ date('d-m-Y H:i') }}</p>
</body>
</html>
