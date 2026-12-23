<section class="content-header">
  <h1>Penjualan <small>Pengiriman ke Pabrik</small></h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-refresh"></i> Transaksi</a></li>
    <li class="active">Penjualan</li>
  </ol>
</section>

<section class="content">

  @if(session("pesan_error"))
    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button>{{ session("pesan_error") }}</div>
  @endif

  <a class="btn btn-app" href="#" data-toggle="modal" data-target="#modal-buat">
    <i class="fa fa-plus"></i> Tambah Penjualan
  </a>

  <div class="callout callout-info">
    <p>Satu penjualan = satu kali pengiriman (truk / surat jalan) ke pabrik. Di dalamnya diisi <b>muatan per pemasok</b>
    (karung, kg, harga beli, biaya muat, ekspedisi), lalu <b>hasil timbangan pabrik</b> (timbangan, potongan kadar air &amp; abu,
    harga pabrik, fee) dan <b>pembayaran dari pabrik</b>. Rugi/laba dihitung otomatis.</p>
  </div>

  <div class="box box-primary">
    <div class="box-header"><h3 class="box-title">Daftar Penjualan</h3></div>
    <div class="box-body">
      <div class="table-responsive">
        <table id="tabel-penjualan" class="table table-bordered table-striped" style="width:100%">
          <thead>
            <tr>
              <th>No</th>
              <th>Tgl Kirim</th>
              <th>No Nota</th>
              <th>Pabrik</th>
              <th>Kg Kirim</th>
              <th>Timbangan Pabrik</th>
              <th>Pembayaran Netto</th>
              <th>Rugi / Laba</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- MODAL BUAT -->
<div class="modal fade" id="modal-buat">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ base_url('penjualan/buat') }}" method="post" autocomplete="off">
@csrf
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Tambah Penjualan (Pengiriman ke Pabrik)</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Pabrik</label>
            <select name="customer_id" class="form-control" required>
              <option value="">- Pilih Pabrik -</option>
              @foreach($customers as $c)
                <option value="{{ $c->id }}">{{ $c->customer_name }}</option>
              @endforeach
            </select>
            <p class="help-block">Pabrik diambil dari menu <a href="{{ base_url('data/pelanggan') }}">Data Pelanggan</a>.</p>
          </div>
          <div class="form-group">
            <label>Tgl Pengiriman Pabrik</label>
            <input type="text" name="date" class="form-control datepicker" data-date-format="dd-mm-yyyy" value="{{ date('d-m-Y') }}" required>
          </div>
          <div class="form-group">
            <label>No Nota / Surat Jalan</label>
            <input type="text" name="sale_uid" class="form-control" placeholder="Opsional">
          </div>
          <div class="form-group">
            <label>Fee Pabrik per Kg</label>
            <input type="text" name="fee_per_kg" class="form-control angka" value="0">
            <p class="help-block">Contoh pada laporan: 200 (Rp 200 x kg timbangan pabrik). Bisa diubah nanti.</p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan &amp; Lanjut</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal modal-danger fade" id="modal-hapus">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Konfirmasi Hapus</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="id_hapus">
        <p>Hapus penjualan <b id="nama_hapus"></b>?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-outline" id="btn_hapus">Hapus</button>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
  var table = $('#tabel-penjualan').DataTable({
    processing: true,
    serverSide: true,
    order: [],
    ajax: { url: "{{ base_url('penjualan/tampil') }}", type: "GET" },
    columnDefs: [
      { targets: [0, 9], orderable: false, searchable: false },
      { targets: [4, 5, 6, 7], className: "text-right" }
    ]
  });

  $('.angka').each(function(){
    new AutoNumeric(this, { decimalCharacter: ',', digitGroupSeparator: '.', decimalPlaces: 2,
      allowDecimalPadding: 'floats', minimumValue: '0', emptyInputBehavior: 'zero' });
  });

  $('#tabel-penjualan').on('click', '.item_hapus', function(){
    $('#id_hapus').val($(this).attr('data'));
    $('#nama_hapus').text($(this).attr('nama'));
    $('#modal-hapus').modal('show');
  });

  $('#btn_hapus').on('click', function(){
    var btn = $(this).prop('disabled', true);
    $.post("{{ base_url('penjualan/hapus') }}", { id_hapus: $('#id_hapus').val() }, function(){
      $('#modal-hapus').modal('hide');
      table.ajax.reload(null, false);
    }).always(function(){ btn.prop('disabled', false); });
  });
});
</script>
