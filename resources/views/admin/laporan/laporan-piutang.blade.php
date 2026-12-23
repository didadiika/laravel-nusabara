<section class="content-header">
  <h1>Laporan Piutang Pabrik</h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-file-text-o"></i> Laporan</a></li>
    <li class="active">Laporan Piutang</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-6">
      <div class="box box-warning">
        <div class="box-header with-border"><h3 class="box-title">Filter Laporan</h3></div>
        <form action="{{ base_url('laporan/laporan-piutang-tampil') }}" method="post" target="_blank" autocomplete="off">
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
            <div class="form-group">
              <label>Pengiriman sampai tanggal</label>
              <input type="text" name="per_tanggal" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('d-m-Y') }}" required>
            </div>
          </div>
          <div class="box-footer">
            <button class="btn btn-app" type="submit"><i class="fa fa-print"></i> Tampilkan</button>
            <button class="btn btn-app" type="reset"><i class="fa fa-refresh"></i> Ulangi</button>
          </div>
        </form>
      </div>
    </div>
    <div class="col-md-6">
      <div class="callout callout-info">
        <h4>Piutang Pabrik</h4>
        <p>Tagihan ke pabrik (Pembayaran Pabrik Netto) yang belum dibayar penuh. Pengiriman yang belum ditimbang
        pabrik ditampilkan terpisah karena nilai tagihannya belum bisa dihitung.</p>
      </div>
    </div>
  </div>
</section>
