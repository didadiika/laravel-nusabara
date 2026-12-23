<section class="content-header">
  <h1>Laporan Penjualan <small>Pengiriman ke Pabrik</small></h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-file-text-o"></i> Laporan</a></li>
    <li class="active">Laporan Penjualan</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-6">
      <div class="box box-warning">
        <div class="box-header with-border"><h3 class="box-title">Filter Laporan</h3></div>
        <form action="{{ base_url('laporan/laporan-penjualan-tampil') }}" method="post" target="_blank" autocomplete="off">
@csrf
          <div class="box-body">
            <div class="form-group">
              <label>Pabrik</label>
              <select name="id_pelanggan" class="form-control">
                <option value="*">Semua Pabrik</option>
                @foreach($pelanggan as $r)
                  <option value="{{ $r->id }}">{{ $r->customer_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="row">
              <div class="col-xs-6 form-group">
                <label>Dari Tgl Kirim</label>
                <input type="text" name="dari" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('01-m-Y') }}" required>
              </div>
              <div class="col-xs-6 form-group">
                <label>Sampai Tgl Kirim</label>
                <input type="text" name="sampai" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('d-m-Y') }}" required>
              </div>
            </div>
            <div class="form-group">
              <label>Status Pembayaran Pabrik</label>
              <select name="status_bayar" class="form-control">
                <option value="*">Semua</option>
                <option value="Belum Lunas">Belum Lunas</option>
                <option value="Lunas">Lunas</option>
              </select>
            </div>
          </div>
          <div class="box-footer">
            <button class="btn btn-app" type="submit" name="format" value="cetak"><i class="fa fa-print"></i> Tampilkan / Cetak</button>
            <button class="btn btn-app" type="submit" name="format" value="excel"><i class="fa fa-file-excel-o"></i> Export Excel</button>
            <button class="btn btn-app" type="reset"><i class="fa fa-refresh"></i> Ulangi</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-md-6">
      <div class="box box-solid">
        <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-question-circle"></i> Cara membaca laporan</h3></div>
        <div class="box-body">
          <dl>
            <dt>Kg &times; Harga = Jumlah</dt><dd>Nilai beli arang dari tiap pemasok.</dd>
            <dt>Total Pengeluaran</dt><dd>Jumlah + Biaya Muat + Ekspedisi + Lain-lain (semua pemasok dalam satu pengiriman).</dd>
            <dt>Susut Timbangan</dt><dd>Timbangan Pabrik &minus; Kg yang dikirim. Minus = berat berkurang.</dd>
            <dt>Hasil Timbangan Pabrik Netto</dt><dd>Timbangan Pabrik &minus; Potongan Kadar Air &amp; Abu.</dd>
            <dt>Pembayaran Pabrik Bruto</dt><dd>Netto &times; Harga Pabrik.</dd>
            <dt>Fee Pabrik</dt><dd>Timbangan Pabrik &times; fee per kg (mis. 200).</dd>
            <dt>Pembayaran Pabrik Netto</dt><dd>Bruto &minus; Fee = uang yang ditagih ke pabrik.</dd>
            <dt>Rugi / Laba</dt><dd>Pembayaran Pabrik Netto &minus; Total Pengeluaran. Angka dalam kurung = rugi.</dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
</section>
