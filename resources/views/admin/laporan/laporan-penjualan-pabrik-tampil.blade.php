@php
/**
 * Laporan Penjualan / Pengiriman Pabrik — format mengikuti arang.pdf
 * Variabel: $sales (dari Sales_model::laporan_penjualan), $judul, $filter (array label=>nilai), $excel (bool)
 *
 * Satu pengiriman bisa berisi beberapa pemasok (baris). Kolom sisi pabrik & Rugi/Laba
 * digabung (rowspan) per pengiriman karena timbangan pabrik berlaku untuk satu truk.
 */
$excel = !empty($excel);

/* Tampilkan angka: di Excel sebagai angka mentah (bisa dijumlah), di layar format Indonesia */
$n = function($v, $dec = 0, $dash = TRUE) use ($excel){
    $v = (float)$v;
    if($excel){
        $fmt = $dec > 0 ? '#,##0.00_);(#,##0.00)' : '#,##0_);(#,##0)';
        return array('val' => round($v, $dec), 'style' => "mso-number-format:'".$fmt."';");
    }
    if($dash && round($v, $dec) == 0){ return array('val' => '-', 'style' => ''); }
    return array('val' => angka_kurung($v, $dec), 'style' => '');
};
/* Cetak satu sel angka */
$td = function($v, $class = '', $dec = 0, $rowspan = 1, $dash = TRUE) use ($n){
    $x = $n($v, $dec, $dash);
    $neg = ((float)$v < 0) ? ' neg' : '';
    return '<td class="num '.$class.$neg.'"'.($rowspan > 1 ? ' rowspan="'.$rowspan.'"' : '').' style="'.$x['style'].'">'.$x['val'].'</td>';
};
$tgl = function($d){ return $d ? date('d-M-y', strtotime($d)) : ''; };

$T = array_fill_keys(array('laba','bags','kg','jumlah','muat','eksp','lain','timbang','susut','potong','netto','keluar','dp','lunas','bruto','fee','bayar'), 0);
@endphp
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{ $judul }}</title>
<style>
  body { font-family: Calibri, Arial, sans-serif; font-size: 10px; margin: 10px; }
  h2 { margin: 0 0 2px 0; font-size: 16px; text-align: center; }
  h3 { margin: 0 0 8px 0; font-size: 13px; text-align: center; font-weight: normal; }
  table.filter td { font-size: 11px; padding: 1px 6px 1px 0; }
  table.lap { border-collapse: collapse; width: 100%; margin-top: 6px; }
  table.lap th, table.lap td { border: 1px solid #000; padding: 2px 3px; }
  table.lap th { background: #fff; font-weight: bold; text-align: center; vertical-align: middle; }
  table.lap td { vertical-align: middle; white-space: nowrap; }
  td.num { text-align: right; }
  td.c { text-align: center; }
  .hijau { background: #e2efda; }            /* kolom hasil rumus, seperti di Excel */
  .merah { color: #ff0000; }
  td.neg { color: #c00000; }
  tr.total td { font-weight: bold; background: #f2f2f2; }
  tr.total td.hijau { background: #e2efda; }
  tr.sep td { border-top: 2px solid #000; }
  .small { font-size: 9px; color: #555; }
  .catatan { margin-top: 8px; font-size: 9px; color: #444; }
  .noPrint { margin: 0 0 8px 0; }
  @media print {
    .noPrint { display: none; }
    @page { size: landscape; margin: 6mm; }
    body { margin: 0; }
  }
</style>
</head>
<body>

@if(!$excel)
<div class="noPrint">
  <button onclick="window.print()">&#128424; Cetak</button>
  <button onclick="window.close()">Tutup</button>
</div>
@endif

<h2>{{ strtoupper(config('app.name')) }}</h2>
<h3>{{ $judul }}</h3>

<table class="filter">
@foreach($filter as $k => $v)
  <tr><td>{{ $k }}</td><td>: <b>{{ $v }}</b></td></tr>
@endforeach
</table>

<table class="lap" border="1">
  <thead>
    <tr>
      <th>Tgl<br>Pengiriman<br>Pabrik</th>
      <th>Nama</th>
      <th>Rugi / Laba</th>
      <th>Jumlah<br>karung</th>
      <th>Kg</th>
      <th>Harga</th>
      <th>Jumlah</th>
      <th>Biaya<br>Muat</th>
      <th>Ekspedisi</th>
      <th>Lain-<br>lain</th>
      <th>Timbangan<br>Pabrik</th>
      <th>Susut<br>Timbangan</th>
      <th>Potongan<br>Kadar Air<br>dan abu</th>
      <th>Hasil<br>Timbangan<br>Pabrik<br>Netto</th>
      <th>Total<br>Pengeluaran</th>
      <th>Harga<br>Pabrik</th>
      <th>Tgl<br>Pembayaran<br>Pabrik</th>
      <th>DP</th>
      <th>Lunas</th>
      <th>Pembayaran<br>Pabrik Bruto</th>
      <th>Fee Pabrik</th>
      <th>Pembayaran<br>Pabrik Netto</th>
    </tr>
  </thead>
  <tbody>
@if(count($sales) == 0)
    <tr><td colspan="22" class="c">Tidak ada data pengiriman pada filter ini.</td></tr>
@endif

@foreach($sales as $s)
@php
    $rows  = max(1, count($s->details));
    $susut = $s->factory_weight - $s->total_kg;
    $T['laba'] += $s->profit;            $T['timbang'] += $s->factory_weight; $T['susut'] += $susut;
    $T['potong'] += $s->deduction_weight; $T['netto'] += $s->netto_weight;   $T['keluar'] += $s->total_expense;
    $T['dp'] += $s->dp;                  $T['lunas'] += $s->lunas;            $T['bruto'] += $s->gross_payment;
    $T['fee'] += $s->fee_total;          $T['bayar'] += $s->net_payment;
    $details = count($s->details) ? $s->details : array(NULL);
    @endphp
    @foreach($details as $i => $d)
@php
        if($d){
            $T['bags'] += $d->bags; $T['kg'] += $d->qty; $T['jumlah'] += $d->sub_total;
            $T['muat'] += $d->load_cost; $T['eksp'] += $d->shipping_cost; $T['lain'] += $d->other_cost;
        }
        @endphp
    <tr{!! $i == 0 ? ' class="sep"' : '' !!}>
      @if($i == 0)
        <td class="c" rowspan="{{ $rows }}">{{ $tgl($s->date) }}
          @if(!$excel)<br><span class="small">{{ $s->customer_name }}{!! $s->sale_uid ? '<br>'.e($s->sale_uid) : '' !!}</span>
          @endif</td>
      @endif
      <td>{!! $d ? e($d->supplier_name) : '<i class="small">(belum ada muatan)</i>' !!}</td>
      @php if($i == 0){ echo $td($s->profit, 'hijau', 0, $rows); } @endphp
      @if($d)
        {!! $td($d->bags, '', 0) !!}
        {!! $td($d->qty, '', ($d->qty == floor($d->qty) ? 0 : 2)) !!}
        {!! $td($d->price) !!}
        {!! $td($d->sub_total, 'hijau') !!}
        {!! $td($d->load_cost) !!}
        {!! $td($d->shipping_cost) !!}
        {!! $td($d->other_cost) !!}
      @else
        <td></td><td></td><td></td><td class="hijau"></td><td></td><td></td><td></td>
      @endif
      @php
      if($i == 0){
        echo $td($s->factory_weight, '', 0, $rows);
        echo $td($susut, 'hijau', 0, $rows, FALSE);
        echo $td($s->deduction_weight, '', 2, $rows);
        echo $td($s->netto_weight, 'hijau', 0, $rows);
        echo $td($s->total_expense, 'merah', 0, $rows);
        echo $td($s->factory_price, '', 0, $rows);
        echo '<td class="c" rowspan="'.$rows.'">'.$tgl($s->tgl_bayar).'</td>';
        echo $td($s->dp, '', 0, $rows);
        echo $td($s->lunas, '', 0, $rows);
        echo $td($s->gross_payment, 'hijau', 0, $rows);
        $fee = $n($s->fee_total);
        echo '<td class="num hijau" rowspan="'.$rows.'" style="'.$fee['style'].'">'.$fee['val']
             .((!$excel && $s->fee_per_kg > 0) ? '<br><span class="small">@'.angka_id($s->fee_per_kg).'/kg</span>' : '').'</td>';
        echo $td($s->net_payment, 'hijau', 0, $rows);
      }
      @endphp
    </tr>
@endforeach
@endforeach
  </tbody>
  <tfoot>
    <tr class="total">
      <td colspan="2" class="c">TOTAL</td>
      {!! $td($T['laba'], 'hijau') !!}
      {!! $td($T['bags']) !!}
      {!! $td($T['kg']) !!}
      <td></td>
      {!! $td($T['jumlah'], 'hijau') !!}
      {!! $td($T['muat']) !!}
      {!! $td($T['eksp']) !!}
      {!! $td($T['lain']) !!}
      {!! $td($T['timbang']) !!}
      {!! $td($T['susut'], 'hijau', 0, 1, FALSE) !!}
      {!! $td($T['potong'], '', 2) !!}
      {!! $td($T['netto'], 'hijau') !!}
      {!! $td($T['keluar'], 'merah') !!}
      <td></td>
      <td></td>
      {!! $td($T['dp']) !!}
      {!! $td($T['lunas']) !!}
      {!! $td($T['bruto'], 'hijau') !!}
      {!! $td($T['fee'], 'hijau') !!}
      {!! $td($T['bayar'], 'hijau') !!}
    </tr>
  </tfoot>
</table>

<div class="catatan">
  Rumus: Jumlah = Kg &times; Harga &nbsp;|&nbsp; Total Pengeluaran = Jumlah + Biaya Muat + Ekspedisi + Lain-lain &nbsp;|&nbsp;
  Susut = Timbangan Pabrik &minus; Kg &nbsp;|&nbsp; Netto = Timbangan Pabrik &minus; Potongan &nbsp;|&nbsp;
  Bruto = Netto &times; Harga Pabrik &nbsp;|&nbsp; Fee = Timbangan Pabrik &times; fee/kg &nbsp;|&nbsp;
  Pembayaran Netto = Bruto &minus; Fee &nbsp;|&nbsp; Rugi/Laba = Pembayaran Netto &minus; Total Pengeluaran.<br>
  Pengiriman yang belum ditimbang pabrik tampil rugi sebesar total pengeluarannya sampai data timbangan pabrik diisi.
  Dicetak: {{ date('d-m-Y H:i') }}
</div>

</body>
</html>
