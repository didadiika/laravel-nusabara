<section class="content-header">
  <h1>Laporan Pembelian <small>Hutang ke Pemasok</small></h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-file-text-o"></i> Laporan</a></li>
    <li class="active">Laporan Pembelian</li>
  </ol>
</section>

<section class="content">
  <div class="row">
    <div class="col-md-6">
      <div class="box box-warning">
        <div class="box-header with-border"><h3 class="box-title">Filter Laporan</h3></div>
        <form action="{{ base_url('laporan/laporan-pembelian-tampil') }}" method="post" target="_blank" autocomplete="off">
@csrf
          <div class="box-body">
            <div class="form-group">
              <label>Pemasok</label>
              <select name="supplier_id" class="form-control">
                <option value="*">Semua Pemasok</option>
                @foreach($suppliers as $r)
                  <option value="{{ $r->id }}">{{ $r->supplier_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="row">
              <div class="col-xs-6 form-group">
                <label>Dari Tanggal</label>
                <input type="text" name="dari" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('01-m-Y') }}" required>
              </div>
              <div class="col-xs-6 form-group">
                <label>Sampai Tanggal</label>
                <input type="text" name="sampai" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('d-m-Y') }}" required>
              </div>
            </div>
          </div>
          <div class="box-footer">
            <button class="btn btn-app" type="submit"><i class="fa fa-print"></i> Tampilkan</button>
            <button class="btn btn-app" type="reset"><i class="fa fa-refresh"></i> Ulangi</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
