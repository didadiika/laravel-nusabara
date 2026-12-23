<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>LAPORAN PEMBELIAN</title>
<link rel="stylesheet" href="{{ asset('assets/dist/css/nota.css') }}" type="text/css" />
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
  <td></td>
</tr>
</table>

  <h2 class="head" style="font-size:20px;">NOTA PEMBELIAN</h2>
  
  @if(count($pembelian) > 0)
@foreach($pembelian as $p)

{{-- ----------------PEMBELIAN----------------- --}}
@if(count($pembelian) > 0)
@php
            /**----------------FOREACH PEMBELIAN-----------------**/

            $baris_tabel = max(count($purchase_details),count($purchase_payments));
            @endphp
            @foreach($pembelian as $r)
            
            
            <div class="table-responsive">
              <table class="tabel">
                <tr>
                  <th>Pengirim :</th>
                  <td>{{ $r->supplier_name }}</td>

                  <th>No Nota :</th>
                  <td>{{ $r->purchase_uid }}</td>
                </tr>
                <tr>
                  <th>Barang :</th>
                  <td>Arang Hitam</td>

                  <th>Status :</th>
                  <td><span class="badge {{ ($r->status == "Done") ? 'btn-primary' : 'btn-warning' }}">{{ $r->status }}</span></td>
                </tr>
              </table>
              <hr>
       
            <!-- BARIS TABEL -->
            @php
            $pay = array();
            $bill = array();
            $costs = array();
            @endphp
            @if($baris_tabel > 0)
            <div class="row">
              <div class="column">
              <table>
                <thead>
                <tr>
                  <td>Tanggal</td>
                  <td>Pembayaran</td>
                  <td>Ket</td>
                </tr>
                </thead>

                @foreach($purchase_payments as $row)
                  <tr>
                    <td>{{ tgl_indo($row->date) }}</td>
                    <td>{{ uang($pay[] = $row->paid) }}</td>
                    <td>{{ $row->type }}</td>
                  </tr>
                @endforeach
                  <tr>
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ uang(array_sum($pay)) }}</strong></td>
                    <td></td>
                  </tr>
              </table>
            </div>

            <div class="column">
              <table>
                <thead>
                <tr>
                  <td>Harga</td>
                  <td>Tonase</td>
                  <td>Karung</td>
                  <td>Sub Total</td>
                  <td>Tanggal Kirim</td>
                </tr>
                </thead>

                @foreach($purchase_details as $rows)
                  <tr>
                    <td>{{ uang($rows->price) }}</td>
                    <td>{{ $rows->qty }}</td>
                    <td>{{ $rows->bags }}</td>
                    <td>{{ uang($bill[] = $rows->sub_total) }}</td>
                    <td>{{ tgl_indo($rows->date_shiping) }}</td>
                  </tr>
                @endforeach
                  <tr>
                    <td colspan="3"><strong>TOTAL</strong></td>
                    <td><strong>{{ uang(array_sum($bill)) }}</strong></td>
                    <td></td>
                  </tr>
              </table>
              </div>
              </div>
            
            
          </div>
            @endif
              <table >
                <thead>
                <tr>
                  <td>Jenis Biaya</td>
                  <td>Biaya</td>
                </tr>
                </thead>

                @foreach($purchase_costs as $cost)
                  <tr>
                    <td>{{ $cost->cost_name }}</td>
                    <td>{{ uang($costs[] = $cost->cost) }}</td>
                  </tr>
                @endforeach
                  <tr>
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ uang(array_sum($costs)) }}</strong></td>
                  </tr>
              </table>
            <!-- END BARIS TABEL -->
          @endforeach
          {{-- ----------------FOREACH PEMBELIAN----------------- --}}
          
        @if($r->status == "Processing")
        
        
        @endif
        @endif
        {{-- ----------------PEMBELIAN----------------- --}}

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