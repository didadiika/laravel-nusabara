<script>
$(document).ready(function(){

$('#selesaiButton').on('click',function(){
          var id=$(this).attr('data');
          $('#ModalSelesai').modal('show');
          $('[name="id_selesai"]').val(id);
      });

        
$('#hapusButton').on('click',function(){
            var id=$(this).attr('data');
            $('#ModalHapus').modal('show');
            $('[name="id_hapus"]').val(id);
        });

$('#btn_selesai').on('click',function(){
  $('#btn_selesai').prop("disabled",true);
    var id=$('#id_selesai').val();
    $.ajax({
    type : "POST",
    url  : "{{ base_url('pembelian/selesai/') }}",
    data : {id_selesai: id},
            success: function(data){
                    $('#ModalSelesai').modal('hide');
                    $('#btn_selesai').prop("disabled",false);
                    location.reload();
            }
        });
        return false;
    });

$("#form-tambah").submit(function(e) {
e.preventDefault(); // avoid to execute the actual submit of the form.
var form = $(this);
var actionUrl = form.attr('action');
var method = form.attr('method');
$.ajax({
    type: method,
    url: actionUrl,
    data: form.serialize(), // serializes the form's elements.
    success: function(data)
    {
      console.log('Submit Berhasil !');
      location.reload();
    },
    error: function (data) {
      console.log('Submit Error !');
    },
});
$("#form-tambah")[0].reset();


});
       
});




function hitungTonase(){
var awal = $("#tonase_0").val().toString().replace(/\./g,"");
var awal = awal.replace(",",".");

var bobot = $("#bobot").val().toString().replace(/\./g,"");
var bobot = bobot.replace(",",".");

$("#tonase_1").val(parseInt(bobot) + parseInt(awal));
}
</script>
<!--MODAL SELESAI-->
<div class="modal modal-primary fade" id="ModalSelesai" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                        <h4 class="modal-title" id="myModalLabel">Konfirmasi Pembelian</h4>
                    </div>
                    <form class="form-horizontal" action="{{ base_url('pembelian/selesai') }}" method="post" id="form-selesai">
@csrf
                    <div class="modal-body">
                                           
                            <input type="hidden" name="id_selesai" id="id_selesai" value="">
                            <div class="alert alert-default"><p>Transaksi yang diselesaikan tidak dapat di edit, lanjutkan ?</p></div>
                                         
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-default" id="btn_selesai" data="{{ request()->segment(4) }}">Ya, lanjutkan</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
<!--END MODAL SELESAI-->

<!--MODAL HAPUS-->
<div class="modal modal-danger fade" id="ModalHapus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                        <h4 class="modal-title" id="myModalLabel">Konfirmasi Penghapusan</h4>
                    </div>
                    <form class="form-horizontal" action="{{ base_url('pembelian/hapus') }}" method="post">
@csrf
                    <div class="modal-body">
                                           
                            <input type="hidden" name="id_hapus" id="id_hapus" value="">
                            <div class="alert alert-default"><p>Apakah Anda yakin mau menghapus Pembelian ini ?</p></div>
                                         
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn_hapus btn btn-default" id="btn_hapus" data="{{ request()->segment(4) }}">Hapus</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!--END MODAL HAPUS-->

<section class="content-header">
<h1>
        Buat Nota Pembelian
      </h1>
      <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-refresh"></i> Transaksi</a></li>
        <li class="active">Pembelian</li>
      </ol>
    </section>

    <section class="content">
    
      <div class="box box-warning">
        <div class="box-header with-border">
          <h3 class="box-title">Data Pembelian dan Timbangan</h3>
        </div>
        <!-- /.box-header -->
    
        <div class="box-body">
            @if(count($pembelian) > 0)
@foreach($pembelian as $r)
            <form role="form" action="{{ base_url('pembelian/simpan') }}" method="post" autocomplete="off" enctype="multipart/form-data">
@csrf
            <input type="hidden" name="id" value="{{ enkripsi_url()->encode($r->id_pembelian) }}">
            <div class="table-responsive">
            <table class="table">
              <tr>
                <th style="width:40%">Tanggal :</th>
                <td>{{ tgl_pecah($r->tanggal) }}</td>

                <th>Pengirim :</th>
                <td>{{ $r->nama_pengirim }}</td>
              </tr>
              <tr>
                <th>No Truk :</th>
                <td>{{ $r->no_polisi }}</td>

                <th>Status :</th>
                <td><span class="badge {{ ($r->status == "Selesai") ? 'btn-primary' : 'btn-warning' }}">{{ $r->status }}</span></td>
              </tr>
            </table>

        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Total Tonase Sebelumnya</label>
                  <input type="text" name="tonase_0" id="tonase_0" class="form-control" readonly placeholder="Total Tonase Sebelumnya" value="0" >
                  <span class="help-block" id="pesanNama"></span>
        </div>

        <div class="row">
        <div class="col-md-6">
        
        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Harga Satuan Beli</label>
                  <input type="text" name="sub_total" id="sub_total" class="form-control" required placeholder="Total Tonase Sebelumnya" value="0" >
                  <span class="help-block" id="pesanNama"></span>
        </div>

        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Harga Satuan KBK</label>
                  <input type="text" name="sub_total" id="sub_total" class="form-control" required placeholder="Total Tonase Sebelumnya" value="0" >
                  <span class="help-block" id="pesanNama"></span>
        </div>
        </div>

        <div class="col-md-6">
        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Total Harga Beli</label>
                  <input type="text" name="kbk" id="kbk" class="form-control" readonly placeholder="Total Tonase Sebelumnya" value="0" >
                  <span class="help-block" id="pesanNama"></span>
        </div>

        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Total Harga KBK</label>
                  <input type="text" name="kbk" id="kbk" class="form-control" readonly placeholder="Total Tonase Sebelumnya" value="0" >
                  <span class="help-block" id="pesanNama"></span>
        </div>
        </div>

        </div>
            
          
          <a href="{{ base_url("transaksi/pembelian") }}" class="btn btn-app">
          <i class="fa fa-save"></i> Simpan
          </a>
         
          <a href="javascript:;" id="hapusButton" class="btn btn-app" data="{{ request()->segment(4) }}">
          <i class="fa fa-trash"></i> Hapus
          </a>
          @if($r->status == "Proses")
          <a href="javascript:;" id="selesaiButton" class="btn btn-app" data="{{ request()->segment(4) }}">
          <i class="fa fa-check"></i> Selesai
          </a>
          @else
          <a href="" class="btn btn-app" target="_blank">
          <i class="fa fa-print"></i> Cetak
          </a>
          @endif
          </form>


          @endforeach
          
          @php
          if($r->status == "Proses") {
          }
          @endphp
        <div class="row">
        <div class="col-md-6">
        <form role="form" action="{{ base_url('pembelian/tambah') }}" method="post" autocomplete="off" id="form-tambah">
@csrf
        <input type="hidden" name="id_pembelian" value="{{ $r->id_pembelian }}">
        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Bobot</label>
                  <input type="number" name="bobot" id="bobot" class="form-control" required="true" placeholder="Bobot" min="1" max="9999999" value="0"  onkeyup="javascript:hitungTonase()">
                  <span class="help-block" id="pesanNama"></span>
        </div>
        
        <button class="btn btn-app" type="submit" id="btn_bobot">
          <i class="fa fa-plus"></i> Tambah Bobot
        </button>

        </div>
        <div class="col-md-6">
        <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Total Tonase Keseluruhan</label>
                  <input type="number" name="tonase_1" id="tonase_1" class="form-control" readonly placeholder="Total Tonase Keseluruhan" value="0">
                  <span class="help-block" id="pesanNama"></span>
        </div>
        </div>
        
        </form>
        </div>
        </div>
        @endif
        @php
        #if(count($timbangan) > 0){
          $jumlah_data = count($timbangan);
          $jumlah_baris = ceil($jumlah_data / 10);
        @endphp
<style>
.grid-container {
  display: grid;
  grid-template-columns: 3fr 3fr 3fr 3fr 3fr 3fr 3fr 3fr 3fr 3fr;
  grid-template-rows: 30px 30px 30px 30px 30px 30px 30px 30px 30px 30px;
}
.grid-container > div {
  border: 1px solid black;
  text-align: center;
  font-size: 15px;
}
/* .grid {
    display: grid;
    grid-template-columns: repeat(5, lfr);
    border-top: 1px solid black;
    border-right: 1px solid black;
}

.grid > span {
    padding: 8px 4px;
    border-left: 1px solid black;
    border-bottom: 1px solid black;
} */
</style>


<div class="grid-container">
  @php $b = array(); @endphp
  @foreach($timbangan as $r)
  <div>{{ (int) $b[] = $r->bobot }}</div>
  @endforeach
</div>
<table class="table table-bordered table-striped">
    <tr>
      <td><strong>Total Tonase</strong></td>
      <td><strong>{{ array_sum($b) }}</strong></td>
    </tr>
    <tr>
      <td><strong>Total Pembelian (Harga Satuan x Tonase)</strong></td>
      <td><strong>{{ array_sum($b) }}</strong></td>
    </tr>
    <tr>
      <td><strong>Total KBK (Harga Satuan KBK x Tonase) </strong></td>
      <td><strong>{{ array_sum($b) }}</strong></td>
    </tr>
  </table>
        {{-- } --}}
        </div>
        <!-- /.box-body -->
        
        
      </div>
      <!-- /.row -->
    </section>