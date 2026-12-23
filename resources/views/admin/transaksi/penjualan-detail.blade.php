@php
$kunci = ($s->status == "Done");               // true = tidak bisa diedit
$dis   = $kunci ? "disabled" : "";
$susut = $s->factory_weight > 0 ? $s->factory_weight - $s->total_kg : 0;
$sisa  = $s->net_payment - $s->total_payments;
@endphp
<section class="content-header">
  <h1>Penjualan <small>{{ $s->customer_name }} &mdash; {{ $s->date ? tgl_indo($s->date) : "-" }}</small></h1>
  <ol class="breadcrumb">
    <li><a href="{{ base_url('transaksi/penjualan') }}"><i class="fa fa-refresh"></i> Penjualan</a></li>
    <li class="active">Detail</li>
  </ol>
</section>

<section class="content">

  @if(session("pesan"))
    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button>{{ session("pesan") }}</div>
  @endif
  @if(session("pesan_error"))
    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button>{{ session("pesan_error") }}</div>
  @endif

  <p>
    <a href="{{ base_url('transaksi/penjualan') }}" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
    <a href="{{ base_url('transaksi/penjualan/cetak/'.$s->id) }}" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Cetak</a>
    @if($kunci)
      <span class="label label-primary" style="font-size:13px;margin-left:8px;">Selesai</span>
      <a data-post href="{{ base_url('transaksi/penjualan/buka/'.$s->id) }}" class="btn btn-warning pull-right"><i class="fa fa-unlock"></i> Buka Kembali</a>
    @else
      <span class="label label-warning" style="font-size:13px;margin-left:8px;">Proses</span>
      <a data-post href="{{ base_url('transaksi/penjualan/selesai/'.$s->id) }}" class="btn btn-success pull-right" data-confirm="Tandai penjualan ini Selesai? Data muatan &amp; hasil pabrik akan dikunci."><i class="fa fa-check"></i> Tandai Selesai</a>
    @endif
  </p>

  <div class="row">
    <!-- ===================== DATA PENGIRIMAN & HASIL PABRIK ===================== -->
    <div class="col-md-5">
      <div class="box box-warning">
        <div class="box-header with-border"><h3 class="box-title">Pengiriman &amp; Hasil Pabrik</h3></div>
        <form action="{{ base_url('penjualan/simpan_pabrik') }}" method="post" autocomplete="off">
@csrf
          <input type="hidden" name="sale_id" value="{{ $s->id }}">
          <div class="box-body">
            <div class="row">
              <div class="col-xs-6 form-group">
                <label>Pabrik</label>
                <select name="customer_id" class="form-control" {{ $dis }}>
                  @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ $c->id == $s->customer_id ? "selected" : "" }}>{{ $c->customer_name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-xs-6 form-group">
                <label>Tgl Pengiriman Pabrik</label>
                <input type="text" name="date" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ $s->date ? date('d-m-Y', strtotime($s->date)) : '' }}" {{ $dis }}>
              </div>
            </div>
            <div class="form-group">
              <label>No Nota / Surat Jalan</label>
              <input type="text" name="sale_uid" class="form-control" value="{{ $s->sale_uid }}" {{ $dis }}>
            </div>
            <hr style="margin:8px 0">
            <p class="text-muted"><i class="fa fa-info-circle"></i> Isi setelah pabrik mengirim hasil timbangan.</p>
            <div class="row">
              <div class="col-xs-6 form-group">
                <label>Timbangan Pabrik (kg)</label>
                <input type="text" name="factory_weight" class="form-control angka" value="{{ angka_input($s->factory_weight) }}" {{ $dis }}>
              </div>
              <div class="col-xs-6 form-group">
                <label>Potongan Kadar Air &amp; Abu (kg)</label>
                <input type="text" name="deduction_weight" class="form-control angka" value="{{ angka_input($s->deduction_weight) }}" {{ $dis }}>
              </div>
              <div class="col-xs-6 form-group">
                <label>Harga Pabrik / kg</label>
                <input type="text" name="factory_price" class="form-control angka" value="{{ angka_input($s->factory_price) }}" {{ $dis }}>
              </div>
              <div class="col-xs-6 form-group">
                <label>Fee Pabrik / kg</label>
                <input type="text" name="fee_per_kg" class="form-control angka" value="{{ angka_input($s->fee_per_kg) }}" {{ $dis }}>
              </div>
            </div>
            <div class="form-group">
              <label>Catatan</label>
              <input type="text" name="note" class="form-control" value="{{ $s->note }}" {{ $dis }}>
            </div>
          </div>
          @if(!$kunci)
          <div class="box-footer"><button type="submit" class="btn btn-warning"><i class="fa fa-save"></i> Simpan</button></div>
          @endif
        </form>
      </div>
    </div>

    <!-- ===================== RINGKASAN ===================== -->
    <div class="col-md-7">
      <div class="box box-success">
        <div class="box-header with-border"><h3 class="box-title">Ringkasan Perhitungan</h3></div>
        <div class="box-body table-responsive no-padding">
          <table class="table table-condensed">
            <tr><th colspan="2" class="bg-gray">Sisi Pembelian</th><th colspan="2" class="bg-gray">Sisi Pabrik</th></tr>
            <tr>
              <td>Jumlah Karung</td><td class="text-right">{{ angka_id($s->total_bags) }}</td>
              <td>Timbangan Pabrik</td><td class="text-right">{{ angka_id($s->factory_weight, 0) }} kg</td>
            </tr>
            <tr>
              <td>Kg Dikirim</td><td class="text-right">{{ angka_id($s->total_kg) }} kg</td>
              <td>Susut Timbangan</td><td class="text-right {{ $susut < 0 ? 'text-red' : '' }}">{{ $s->factory_weight > 0 ? angka_kurung($susut)." kg" : "-" }}</td>
            </tr>
            <tr>
              <td>Jumlah (Kg x Harga)</td><td class="text-right">{{ uang($s->total_purchase) }}</td>
              <td>Potongan Kadar Air &amp; Abu</td><td class="text-right">{{ angka_id($s->deduction_weight, 2) }} kg</td>
            </tr>
            <tr>
              <td>Biaya Muat + Ekspedisi + Lain</td><td class="text-right">{{ uang($s->total_cost) }}</td>
              <td>Timbangan Pabrik Netto</td><td class="text-right">{{ angka_id($s->netto_weight, 2) }} kg</td>
            </tr>
            <tr>
              <th>Total Pengeluaran</th><th class="text-right text-red">{{ uang($s->total_expense) }}</th>
              <td>Pembayaran Bruto (Netto x {{ angka_id($s->factory_price) }})</td><td class="text-right">{{ uang($s->gross_payment) }}</td>
            </tr>
            <tr>
              <td></td><td></td>
              <td>Fee Pabrik ({{ angka_id($s->factory_weight) }} x {{ angka_id($s->fee_per_kg) }})</td><td class="text-right">({{ uang($s->fee_total) }})</td>
            </tr>
            <tr>
              <td></td><td></td>
              <th>Pembayaran Pabrik Netto</th><th class="text-right">{{ uang($s->net_payment) }}</th>
            </tr>
            <tr class="{{ $s->profit < 0 ? 'danger' : 'success' }}" style="font-size:16px">
              <th colspan="3">RUGI / LABA = Pembayaran Netto &minus; Total Pengeluaran</th>
              <th class="text-right">{!! $s->factory_weight > 0 ? angka_kurung($s->profit) : '<small class="text-muted">belum ditimbang</small>' !!}</th>
            </tr>
            <tr>
              <td colspan="2"></td>
              <td>Sudah dibayar pabrik</td><td class="text-right">{{ uang($s->total_payments) }}</td>
            </tr>
            <tr>
              <td colspan="2"></td>
              <th>Sisa Piutang</th><th class="text-right">{{ uang(max(0, $sisa)) }}
                {!! $s->payment_status == "Lunas" ? '<span class="label label-success">Lunas</span>' : '<span class="label label-danger">Belum Lunas</span>' !!}</th>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ===================== MUATAN PER PEMASOK ===================== -->
  <div class="box box-primary">
    <div class="box-header with-border"><h3 class="box-title">Muatan per Pemasok</h3></div>
    <div class="box-body table-responsive">
      <table class="table table-bordered table-condensed">
        <thead>
          <tr class="bg-gray">
            <th>No</th><th>Nama Pemasok</th><th class="text-right">Karung</th><th class="text-right">Kg</th>
            <th class="text-right">Harga</th><th class="text-right">Jumlah</th><th class="text-right">Biaya Muat</th>
            <th class="text-right">Ekspedisi</th><th class="text-right">Lain-lain</th><th class="text-right">Total</th>
            <th>Keterangan</th>@if(!$kunci)<th></th>
            @endif
          </tr>
        </thead>
        <tbody>
        @if(count($details) == 0)
          <tr><td colspan="12" class="text-center text-muted">Belum ada muatan. Tambahkan lewat form di bawah.</td></tr>
        @endif
        @php $no = 0; $t = array("bags"=>0,"qty"=>0,"sub"=>0,"muat"=>0,"eksp"=>0,"lain"=>0,"tot"=>0); @endphp
        @foreach($details as $d)
@php
        $no++;
          $t["bags"] += $d->bags; $t["qty"] += $d->qty; $t["sub"] += $d->sub_total; $t["muat"] += $d->load_cost;
          $t["eksp"] += $d->shipping_cost; $t["lain"] += $d->other_cost; $t["tot"] += $d->total_expense;
        @endphp
          <tr>
            <td>{{ $no }}</td>
            <td>{{ $d->supplier_name }}</td>
            <td class="text-right">{{ angka_id($d->bags) }}</td>
            <td class="text-right">{{ angka_id($d->qty, $d->qty == floor($d->qty) ? 0 : 2) }}</td>
            <td class="text-right">{{ angka_id($d->price) }}</td>
            <td class="text-right">{{ uang($d->sub_total) }}</td>
            <td class="text-right">{{ uang($d->load_cost) }}</td>
            <td class="text-right">{{ uang($d->shipping_cost) }}</td>
            <td class="text-right">{{ uang($d->other_cost) }}</td>
            <td class="text-right"><b>{{ uang($d->total_expense) }}</b></td>
            <td>{{ $d->note }}
              @if($d->purchase_uid)<br><small class="text-muted">Dari pembelian: {{ $d->purchase_uid }}</small>
              @endif</td>
            @if(!$kunci)
            <td><a data-post href="{{ base_url('transaksi/penjualan/hapus-muatan/'.$d->id) }}" class="btn btn-xs btn-danger" data-confirm="Hapus muatan {{ $d->supplier_name }}?"><i class="fa fa-trash"></i></a></td>
            @endif
          </tr>
        @endforeach
        </tbody>
        @if($no > 0)
        <tfoot>
          <tr class="bg-gray">
            <th colspan="2">TOTAL</th>
            <th class="text-right">{{ angka_id($t["bags"]) }}</th>
            <th class="text-right">{{ angka_id($t["qty"]) }}</th>
            <th></th>
            <th class="text-right">{{ uang($t["sub"]) }}</th>
            <th class="text-right">{{ uang($t["muat"]) }}</th>
            <th class="text-right">{{ uang($t["eksp"]) }}</th>
            <th class="text-right">{{ uang($t["lain"]) }}</th>
            <th class="text-right">{{ uang($t["tot"]) }}</th>
            <th colspan="2"></th>
          </tr>
        </tfoot>
        @endif
      </table>
    </div>

    @if(!$kunci)
    <form action="{{ base_url('penjualan/tambah_muatan') }}" method="post" autocomplete="off">
@csrf
      <input type="hidden" name="sale_id" value="{{ $s->id }}">
      <div class="box-footer" style="background:#f9f9f9">
        <h4 style="margin-top:0">Tambah Muatan</h4>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Ambil dari Pengiriman di menu Pembelian <small class="text-muted">(opsional)</small></label>
            <select name="purchase_detail_id" id="purchase_detail_id" class="form-control">
              <option value="">- Isi manual -</option>
              @foreach($pengiriman_pembelian as $pp)
                <option value="{{ $pp->id }}" data-supplier="{{ $pp->supplier_id }}"
                  data-qty="{{ (float)$pp->qty }}" data-price="{{ (float)$pp->price }}" data-bags="{{ (int)$pp->bags }}">
                  {!! e($pp->supplier_name)." | Nota ".e($pp->purchase_uid)." | ".($pp->date_shiping ? date('d-m-Y', strtotime($pp->date_shiping)) : '-')." | ".angka_id($pp->qty)." kg @ ".angka_id($pp->price) !!}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6 form-group">
            <label>Pemasok (Nama)</label>
            <select name="supplier_id" id="supplier_id" class="form-control" required>
              <option value="">- Pilih Pemasok -</option>
              @foreach($suppliers as $sp)
                <option value="{{ $sp->id }}">{{ $sp->supplier_name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-2 col-xs-6 form-group"><label>Jumlah Karung</label><input type="text" name="bags" id="bags" class="form-control angka" value="0"></div>
          <div class="col-md-2 col-xs-6 form-group"><label>Kg</label><input type="text" name="qty" id="qty" class="form-control angka" required></div>
          <div class="col-md-2 col-xs-6 form-group"><label>Harga Beli / kg</label><input type="text" name="price" id="price" class="form-control angka" required></div>
          <div class="col-md-2 col-xs-6 form-group"><label>Jumlah</label><input type="text" id="jumlah_view" class="form-control" readonly></div>
          <div class="col-md-2 col-xs-6 form-group"><label>Biaya Muat</label><input type="text" name="load_cost" class="form-control angka" value="0"></div>
          <div class="col-md-2 col-xs-6 form-group"><label>Ekspedisi</label><input type="text" name="shipping_cost" class="form-control angka" value="0"></div>
          <div class="col-md-2 col-xs-6 form-group"><label>Lain-lain</label><input type="text" name="other_cost" class="form-control angka" value="0"></div>
          <div class="col-md-6 col-xs-12 form-group"><label>Keterangan</label><input type="text" name="note" class="form-control"></div>
          <div class="col-md-4 col-xs-12 form-group"><label>&nbsp;</label><button type="submit" class="btn btn-primary btn-block"><i class="fa fa-plus"></i> Tambah Muatan</button></div>
        </div>
      </div>
    </form>
    @endif
  </div>

  <!-- ===================== PEMBAYARAN DARI PABRIK ===================== -->
  <div class="row">
    <div class="col-md-7">
      <div class="box box-info">
        <div class="box-header with-border"><h3 class="box-title">Pembayaran dari Pabrik</h3></div>
        <div class="box-body table-responsive no-padding">
          <table class="table table-bordered table-condensed">
            <tr class="bg-gray"><th>Tanggal</th><th>Jenis</th><th class="text-right">Nominal</th><th>Keterangan</th><th></th></tr>
            @if(count($payments) == 0)<tr><td colspan="5" class="text-center text-muted">Belum ada pembayaran.</td></tr>
            @endif
            @foreach($payments as $p)
            <tr>
              <td>{{ $p->date ? date('d-m-Y', strtotime($p->date)) : '-' }}</td>
              <td>{{ $p->type }}</td>
              <td class="text-right">{{ uang($p->paid) }}</td>
              <td>{{ $p->note }}</td>
              <td><a data-post href="{{ base_url('transaksi/penjualan/hapus-bayar/'.$p->id) }}" class="btn btn-xs btn-danger" data-confirm="Hapus pembayaran {{ uang($p->paid) }}?"><i class="fa fa-trash"></i></a></td>
            </tr>
            @endforeach
            <tr><th colspan="2">Total Dibayar</th><th class="text-right">{{ uang($s->total_payments) }}</th><th colspan="2">Sisa: {{ uang(max(0, $sisa)) }}</th></tr>
          </table>
        </div>
      </div>
    </div>
    <div class="col-md-5">
      <div class="box box-info">
        <div class="box-header with-border"><h3 class="box-title">Input Pembayaran Pabrik</h3></div>
        <form action="{{ base_url('penjualan/tambah_bayar') }}" method="post" autocomplete="off">
@csrf
          <input type="hidden" name="sale_id" value="{{ $s->id }}">
          <div class="box-body">
            <div class="row">
              <div class="col-xs-6 form-group"><label>Tanggal</label><input type="text" name="date" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('d-m-Y') }}" required></div>
              <div class="col-xs-6 form-group"><label>Jenis</label>
                <select name="type" class="form-control"><option value="DP">DP</option><option value="Pelunasan">Pelunasan</option></select></div>
            </div>
            <div class="form-group"><label>Nominal</label><input type="text" name="paid" class="form-control angka" value="{{ $sisa > 0 ? angka_input($sisa) : '0' }}" required></div>
            <div class="form-group"><label>Keterangan</label><input type="text" name="note" class="form-control" placeholder="mis. transfer BCA"></div>
          </div>
          <div class="box-footer"><button type="submit" class="btn btn-info"><i class="fa fa-save"></i> Simpan Pembayaran</button></div>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
$(document).ready(function(){
  var opsi = { decimalCharacter: ',', digitGroupSeparator: '.', decimalPlaces: 2,
               allowDecimalPadding: 'floats', minimumValue: '0', emptyInputBehavior: 'zero' };
  $('.angka').each(function(){ new AutoNumeric(this, opsi); });

  function ambil(id){ var el = AutoNumeric.getAutoNumericElement('#'+id); return el ? (el.getNumber() || 0) : 0; }
  function hitungJumlah(){
    var j = Math.round(ambil('qty') * ambil('price'));
    $('#jumlah_view').val(j.toLocaleString('id-ID'));
  }
  $('#qty, #price').on('keyup change', hitungJumlah);

  // Isi otomatis dari pengiriman pembelian
  $('#purchase_detail_id').on('change', function(){
    var o = $(this).find(':selected');
    if(!o.val()){ $('#supplier_id').prop('disabled', false); return; }
    $('#supplier_id').val(o.data('supplier'));
    AutoNumeric.getAutoNumericElement('#qty').set(o.data('qty'));
    AutoNumeric.getAutoNumericElement('#price').set(o.data('price'));
    AutoNumeric.getAutoNumericElement('#bags').set(o.data('bags'));
    hitungJumlah();
  });
});
</script>
