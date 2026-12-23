<script>
  function uang(b)
  { 
  var _minus = false;
  if (b<0) _minus = true;
  b = b.toString();
  b=b.replace(".","");
  b=b.replace("-","");
  c = "";
  panjang = b.length;
  j = 0;
  for (i = panjang; i > 0; i--){
     j = j + 1;
     if (((j % 3) == 1) && (j != 1)){
       c = b.substr(i-1,1) + "." + c;
     } else {
       c = b.substr(i-1,1) + c;
     }
  }
  if (_minus) c = "-" + c ;
    
  hasil = c;
  return hasil;
  }
$(document).ready(function(){
        
$('#hapusButtonPaid').on('click',function(){
            var id=$(this).attr('data');
            $('#ModalHapus').modal('show');
            $('[name="id_hapus"]').val(id);
        });

$('#hapusButtonItem').on('click',function(){
    var id=$(this).attr('data');
    $('#ModalHapus').modal('show');
    $('[name="id_hapus"]').val(id);
});

       
});




function hitung(){
let price = $("#price").val().toString().replace(/\./g,"");
price = price.replace(",",".");

let qty = $("#qty").val().toString().replace(/\./g,"");
qty = qty.replace(",",".");

$("#sub_total").val(uang(parseInt(price) * parseInt(qty)));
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

  <!--MODAL BOBOT-->
<div class="modal modal-warning fade" id="ModalBobot" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                <h4 class="modal-title" id="myModalLabel">Ubah Bobot</h4>
            </div>
            <form  action="{{ base_url('pembelian/update') }}" method="post" id="form-update-bobot">
@csrf
            <div class="modal-body">
                                    
            <input type="hidden" name="id_edit" id="id_edit" value="">
              <div id="tagNama" class="form-group">
                  <label class="control-label" for="inputError"><i id="iconNama"></i> Bobot</label>
                  <input type="number" name="bobot_update" id="bobot_update" class="form-control" placeholder="Bobot" required min="1">
                  <span class="help-block" id="pesanNama"></span>
              </div>
                                  
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> Tutup</button>
                <button type="submit" class="btn_update btn btn-default" id="btn_update"><i class="fa fa-save"></i>Update</button>
                </form>
                <button type="button" class="btn_hapus_bobot btn btn-default pull-left" id="btn_hapus_bobot"><i class="fa fa-trash"></i> Hapus</button>
            </div>
            
        </div>
    </div>
</div>
<!--END MODAL BOBOT-->

<section class="content-header">
<h1>
        Buat Transaksi
      </h1>
      <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-refresh"></i> Transaksi</a></li>
        <li class="active">Buat Transaksi Baru</li>
      </ol>
    </section>

    <section class="content">
    
    <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#pembelian" data-toggle="tab">Pembelian</a></li>
            </ul>

 <div class="tab-content">
    <div class="tab-pane active" id="pembelian">
      <div class="box box-warning">
        <div class="box-header with-border">
          <h3 class="box-title">Data Pembelian</h3>
        </div>
        <!-- /.box-header -->
    
        <div class="box-body">
          {{-- ----------------PEMBELIAN----------------- --}}
          @if(count($pembelian) > 0)
@php
            /**----------------FOREACH PEMBELIAN-----------------**/

            $baris_tabel = max(count($purchase_details),count($purchase_payments));
            @endphp
            @foreach($pembelian as $r)
            
            <input type="hidden" name="id" value="{{ $r->id }}">
            <div class="table-responsive">
              <table class="table">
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
                  <td><span class="badge {{ ($r->status == "Done") ? 'btn-primary' : 'btn-warning' }}">{{ $r->status == "Done" ? "Selesai" : "Proses" }}</span></td>
                </tr>
              </table>
            <div>
              <hr>
       
            <!-- BARIS TABEL -->
            @php
            $pay = array();
            $bill = array();
            $costs = array();
            $laba = array();
            @endphp
            @if($baris_tabel > 0)
            <div class="row">
            <div class="col-md-6">
            <div class="table-responsive">
              <table class="table table-bordered col-md-6">
                <tr>
                  <th>Tanggal</th>
                  <th>Pembayaran</th>
                  <th>Ket</th>
                  <th>Hapus</th>
                </tr>

                @foreach($purchase_payments as $row)
                  <tr>
                    <td>{{ tgl_indo($row->date) }}</td>
                    <td>{{ uang($pay[] = $row->paid) }}</td>
                    <td>{{ $row->type }}</td>
                    <td><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modal-hapus-payment-{{ $row->id }}">Delete</a></td>
                    <div class="modal modal-danger fade" id="modal-hapus-payment-{{ $row->id }}">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title">Konfirmasi Hapus Pembayaran</h4>
                              </div>
                              <div class="modal-body">
                                <p>Hapus data pembayaran: {{ $row->type }} Tanggal {{ tgl_indo($row->date) }} Sejumlah {{ uang($row->paid) }} ?</p>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Batal</button>
                                <a data-post href="{{ base_url('transaksi/pembelian/hapus-bayar/'.$row->id) }}" class="btn btn-outline">Hapus</a>
                              </div>
                            </div>
                            <!-- /.modal-content -->
                          </div>
                          <!-- /.modal-dialog -->
                        </div>
                  </tr>
                @endforeach
                  <tr>
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ uang(array_sum($pay)) }}</strong></td>
                    <td></td>
                  </tr>
              </table>
            </div>
            </div>

            <div class="col-md-6">
            <div class="table-responsive">
              <table class="table table-bordered col-md-6">
                <tr>
                  <th>Harga (Jual - Beli)</th>
                  <th>Tonase</th>
                  <th>Karung</th>
                  <th>Sub Total Beli</th>
                  <th>Laba</th>
                  <th>Tgl Kirim</th>
                  <th>Hapus</th>
                </tr>

                @foreach($purchase_details as $rows)
                  <tr>
                    <td>{{ uang($rows->price_sale). '-' .uang($rows->price) }}</td>
                    <td>{{ $rows->qty }}</td>
                    <td>{{ $rows->bags }}</td>
                    <td>{{ uang($bill[] = $rows->sub_total) }}</td>
                    <td>{{ uang($laba[] = ($rows->price_sale - $rows->price) * $rows->qty) }}</td>
                    <td>{{ tgl_indo($rows->date_shiping) }}</td>
                    <td><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modal-hapus-item-{{ $rows->id }}">Delete</a></td>
                      <div class="modal modal-danger fade" id="modal-hapus-item-{{ $rows->id }}">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span></button>
                                  <h4 class="modal-title">Konfirmasi Hapus Item</h4>
                                </div>
                                <div class="modal-body">
                                  <p>Hapus data Item ?</p>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Batal</button>
                                  <a data-post href="{{ base_url('transaksi/pembelian/hapus-item/'.$rows->id) }}" class="btn btn-outline">Hapus</a>
                                </div>
                              </div>
                              <!-- /.modal-content -->
                            </div>
                            <!-- /.modal-dialog -->
                      </div>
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
            <div class="table-responsive">
              <table class="table table-bordered">
                <tr>
                  <th>Jenis Biaya</th>
                  <th>Biaya</th>
                  <th>Keterangan</th>
                  <th>Hapus</th>
                </tr>

                @foreach($purchase_costs as $cost)
                  <tr>
                    <td>{{ $cost->cost_name }}</td>
                    <td>{{ uang($costs[] = $cost->cost) }}</td>
                    <td>{{ $cost->description }}</td>
                    <td><a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modal-hapus-cost-{{ $cost->id }}">Delete</a></td>

                      <div class="modal modal-danger fade" id="modal-hapus-cost-{{ $cost->id }}">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title">Konfirmasi Hapus Cost</h4>
                                  </div>
                                  <div class="modal-body">
                                    <p>Hapus data Pengeluaran: {{ $cost->description }} Sebesar {{ uang($cost->cost) }} ?</p>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-outline pull-left" data-dismiss="modal">Batal</button>
                                    <a data-post href="{{ base_url('transaksi/pembelian/hapus-cost/'.$cost->id) }}" class="btn btn-outline">Hapus</a>
                                  </div>
                                </div>
                                <!-- /.modal-content -->
                              </div>
                              <!-- /.modal-dialog -->
                      </div>

                  </tr>
                @endforeach
                  <tr>
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ uang(array_sum($costs)) }}</strong></td>
                  </tr>
                  <tr>
                    <td><strong>LABA BERSIH</strong></td>
                    <td><strong>{{ uang(array_sum($laba) - array_sum($costs)) }}</strong></td>
                  </tr>
              </table>
            </div>
            <!-- END BARIS TABEL -->
          @endforeach
          {{-- ----------------FOREACH PEMBELIAN----------------- --}}
          
        @if($r->status == "Processing")
        
        
        @endif
        @endif
        {{-- ----------------PEMBELIAN----------------- --}}
        </div>
        <!-- /.box-body -->
        
        
      </div>
      </div>
      </div>
      
      <!-- /.row -->



      <div class="row">
        
        <div class="col-md-4">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Pembayaran</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="{{ base_url('pembelian/tambah_bayar') }}" method="post" autocomplete="off">
@csrf
              <!-- Purchase ID -->
              <input type="hidden" name="purchase_id" value="{{ request()->segment(4) }}">

              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Tanggal Bayar</label>
                  <input type="text" name="tanggal_bayar" id="tanggal_bayar" data-date-format="dd-mm-yyyy" data-date-end-date="0d" class="form-control datepicker" placeholder="Tanggal Bayar" value="{{ date("d-m-Y") }}" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Jumlah Bayar</label>
                  <input type="text" name="jumlah_bayar" id="jumlah_bayar" class="form-control" placeholder="Jumlah Bayar" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Jenis</label>
                  <select name="jenis" class="form-control" required>
                    <option value="DP">DP</option>
                    <option value="Pelunasan">Pelunasan</option>
                  </select>
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-4">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Pengeluaran</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="{{ base_url('pembelian/tambah_cost') }}" method="post" autocomplete="off">
@csrf
              <!-- Purchase ID -->
              <input type="hidden" name="purchase_id" value="{{ request()->segment(4) }}">

              <div class="box-body">
                <div id="tagNama" class="form-group">
                    <label class="control-label" for="inputError"><i id="iconNama"></i> Pilih Jenis</label>
                    <select name="cost_type_id"  class="form-control" id="cost_type_id" required>
                      @php
                        foreach($cost_types as $cost_type){
                          echo "<option value='".e($cost_type->id)."'>".e($cost_type->cost_name)."</option>";
                        }
                        @endphp
                    </select>
                    <span class="help-block" id="pesanNama"></span>
                </div>

                <div class="form-group">
                      <label for="exampleInputEmail1">Jumlah Pengeluaran</label>
                      <input type="text" name="cost" id="cost" class="form-control" placeholder="Jumlah Penegluaran" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Keterangan</label>
                  <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Keterangan">
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-4">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Pengiriman</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" action="{{ base_url('pembelian/tambah_item') }}" method="post" autocomplete="off">
@csrf
              <!-- Purchase ID -->
              <input type="hidden" name="purchase_id" value="{{ request()->segment(4) }}">

              <div class="box-body">
                <div id="tagNama" class="form-group">
                    <label class="control-label" for="inputError"><i id="iconNama"></i> Pilih Barang</label>
                    <select name="product_id"  class="form-control select2" style="width: 100%;" id="product_id" required>
                    </select>
                    <span class="help-block" id="pesanNama"></span>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Tanggal Kirim</label>
                  <input type="text" name="date_shiping" id="date_shiping" data-date-format="dd-mm-yyyy" data-date-end-date="0d" class="form-control datepicker" placeholder="Tanggal Kirim" value="{{ date("d-m-Y") }}" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Harga Beli</label>
                  <input type="text" name="price" id="price" class="form-control" placeholder="Harga Beli" onKeyup="hitung()" onChange="hitung()" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Harga Jual</label>
                  <input type="text" name="price_sale" id="price_sale" class="form-control" placeholder="Harga Jual" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Tonase</label>
                  <input type="number" name="qty" id="qty" class="form-control" placeholder="Tonase" value="1" min="1" required onKeyup="hitung()" onChange="hitung()">
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Karung</label>
                  <input type="text" name="bags" id="bags" class="form-control" placeholder="Karung" required>
                </div>

                <div class="form-group">
                  <label for="exampleInputEmail1">Sub Total Pembelian</label>
                  <input type="text" name="sub_total" id="sub_total" class="form-control" placeholder="Sub Total" readonly>
                </div>

              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>

    

  </div>
  </div>

    </section>