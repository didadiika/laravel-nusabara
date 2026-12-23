<?php

namespace App\Http\Controllers;

use App\Models\PembelianDModel;
use App\Models\PembelianModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Programmer") {
            $html .= view('programmer.template.header');
            $html .= view('programmer.template.menu');

        } else if($level == "Owner") {
            $html .= view('owner.template.header');
            $html .= view('owner.template.menu');
        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
        }
        $html .= view('admin.transaksi.pembelian');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $pembelian_model = new PembelianModel();
        $start = $request->query("start", 0);
        $no = $start + 1;
        $d = $pembelian_model->make_datatables();
        $data = array();
        foreach($d as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = $r->date ? date("d-m-Y", strtotime($r->date)) : date("d-m-Y", strtotime($r->created_at));
            $sub_array[] = e($r->purchase_uid);
            $sub_array[] = e($r->supplier_name);
            $sub_array[] = uang($r->total);

            if($r->status == "Processing") {
                $sub_array[] = '<span class="badge btn-warning">Proses</span>';
                $sub_array[] = '
                <div class="btn-group">
                <button type="button" class="btn btn-default">Pilih</button>
                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <span class="caret"></span>
                    <span class="sr-only">Toggle Dropdown</span>
                </button>
                    <ul class="dropdown-menu" role="menu">
                    <li><a href="'.base_url('transaksi/pembelian/tambah-transaksi/'.$r->id).'">Tambah Transaksi</a></li>
                    <li><a href="'.base_url('transaksi/pembelian/cetak-nota/'.$r->id).'" target="_blank">Cetak</a></li>
                    <li><a href="javascript:;" class="item_selesai" data-selesai="'.e($r->id).'">Selesai</a></li>
                    <li><a href="javascript:;" class="item_hapus" data="'.e($r->id).'" >Hapus</a></li>
                    </ul>
                </div>';

            } else {

                $sub_array[] = '<span class="badge btn-primary">Selesai</span>';
                $sub_array[] = '
                <div class="btn-group">
                <button type="button" class="btn btn-default">Pilih</button>
                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <span class="caret"></span>
                    <span class="sr-only">Toggle Dropdown</span>
                </button>
                    <ul class="dropdown-menu" role="menu">
                    <li><a href="'.base_url('transaksi/pembelian/tambah-transaksi/'.$r->id).'">Lihat</a></li>
                    <li><a data-post href="'.base_url('pembelian/buka/'.$r->id).'">Buka Kembali</a></li>
                    <li><a href="'.base_url('transaksi/pembelian/cetak-nota/'.$r->id).'" target="_blank">Cetak</a></li>
                    <li><a href="javascript:;" class="item_hapus" data="'.e($r->id).'" >Hapus</a></li>
                    </ul>
                </div>';

            }

            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->query("draw") !== null) {
            $draw = $request->query("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $pembelian_model->get_all_data(),
            "recordsFiltered" 	=> $pembelian_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function tambah_transaksi(Request $request, $id)
    {
        $html = '';

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Programmer") {
            $html .= view('programmer.template.header');
            $html .= view('programmer.template.menu');

        } else if($level == "Owner") {
            $html .= view('owner.template.header');
            $html .= view('owner.template.menu');
        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
        }

        if($id) {
            #$id = $request->segment(4);
            $pembelian_model = new PembelianModel();
            $data['cost_types'] = DB::select("select * from cost_types where deleted_at is null");
            $data["pembelian"] = DB::select("select purchases.*, suppliers.supplier_name from purchases, suppliers where purchases.id=? and purchases.supplier_id = suppliers.id", [$id]);
            $data["purchase_details"] = DB::select("select purchase_details.*, products.product_name from purchase_details, products where purchase_details.purchase_id=? and purchase_details.product_id = products.id", [$id]);
            $data["purchase_payments"] = DB::select("select purchase_payments.* from purchase_payments where purchase_payments.purchase_id=? ", [$id]);
            $data["purchase_costs"] = DB::select("select purchase_costs.*, cost_types.cost_name from purchase_costs, cost_types where purchase_costs.purchase_id=? and purchase_costs.cost_type_id = cost_types.id", [$id]);
            $data["purchase_details_and_payments"] = DB::select("select purchase_payments.*, purchase_payments.id as purchase_payment_id, purchase_details.*, purchase_details.id as purchase_detail_id from purchases INNER JOIN purchase_payments on purchases.id = purchase_payments.purchase_id LEFT JOIN purchase_details on purchases.id = purchase_details.purchase_id where purchases.id=?", [$id]);

            $html .= view('admin.transaksi.pembelian-inputing', $data);
        }
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function buat(Request $request)
    {
        $id_supplier = $request->post("id_supplier");
        $no_nota = $request->post("no_nota");

        $id = id_primary();
        $tanggal = $request->post("tanggal") ? tgl_pecah($request->post("tanggal")) : date("Y-m-d");
        $data = array("id"=>$id,"supplier_id"=>$id_supplier,"purchase_uid"=>$no_nota,"date"=>$tanggal,"status"=>"Processing");
        $pembelian_model = new PembelianModel();
        $pembelian_model->simpan_data("purchases",$data);

        #return redirect('data/pengirim');

    }

    public function tambah_bayar(Request $request)
    {
        $id = id_primary();
        $purchase_id = $request->post("purchase_id");
        $tanggal_bayar = tgl_pecah($request->post("tanggal_bayar"));
        $jumlah_bayar = uangPecahDecimal($request->post("jumlah_bayar"));
        $jenis = $request->post("jenis");

        DB::insert("insert into purchase_payments (id,purchase_id,date,paid,type) values (?,?,?,?,?)", [(string) $id, (string) $purchase_id, (string) $tanggal_bayar, (string) $jumlah_bayar, (string) $jenis]);
        $tot = DB::select("select sum(paid) as paids from purchase_payments where purchase_id=? ", [$purchase_id]);
        $total = 0;
        if(count($tot) > 0) {
            foreach($tot as $t) {
                $total = $t->paids;
            }
        }
        DB::update("update purchases set total_payments = ? where id=? ", [(string) $total, (string) $purchase_id]);
        $this->hitung_ulang($purchase_id);
        return redirect('transaksi/pembelian/tambah-transaksi/'.$purchase_id);
    }

    public function hapus_bayar($id)
    {

        #Hapus tabel transaksi dan transaksi_pembelian
        $p = DB::select("select * from purchase_payments where id=? ", [$id]);
        if(count($p) > 0) {
            foreach($p as $r) {
                $purchase_id = $r->purchase_id;
            }
            $where = array("id"=>$id);

            $pembelian_model = new PembelianModel();
            $pembelian_model->hapus_data("purchase_payments",$where);
            $this->hitung_ulang($purchase_id);
            return redirect('transaksi/pembelian/tambah-transaksi/'.$purchase_id);
        }

    }

    public function tambah_item(Request $request)
    {
        $id = id_primary();
        $purchase_id = $request->post("purchase_id");
        $product_id = $request->post("product_id");
        $date_shiping = tgl_pecah($request->post("date_shiping"));
        $price = uangPecahDecimal($request->post("price"));
        $price_sale = uangPecahDecimal($request->post("price_sale"));
        $qty = (int)uangPecah($request->post("qty"));
        $bags = (int)uangPecah($request->post("bags"));
        $sub_total = $price * $qty;

        DB::insert("insert into purchase_details (id,purchase_id,product_id,date_shiping,qty,price,price_sale,bags,sub_total) values
        (?,?,?,?,?,?,?,?,?)", [(string) $id, (string) $purchase_id, (string) $product_id, (string) $date_shiping, (string) $qty, (string) $price, (string) $price_sale, (string) $bags, (string) $sub_total]);
        $tot = DB::select("select sum(sub_total) as total from purchase_details where purchase_id=? ", [$purchase_id]);
        $total = 0;
        if(count($tot) > 0) {
            foreach($tot as $t) {
                $total = $t->total;
            }
        }
        DB::update("update purchases set total = ? where id=? ", [(string) $total, (string) $purchase_id]);
        $this->hitung_ulang($purchase_id);
        return redirect('transaksi/pembelian/tambah-transaksi/'.$purchase_id);
    }

    public function hapus_item($id)
    {

        #Hapus tabel transaksi dan transaksi_pembelian
        $p = DB::select("select * from purchase_details where id=? ", [$id]);
        if(count($p) > 0) {
            foreach($p as $r) {
                $purchase_id = $r->purchase_id;
            }
            $where = array("id"=>$id);

            $pembelian_model = new PembelianModel();
            $pembelian_model->hapus_data("purchase_details",$where);
            $this->hitung_ulang($purchase_id);
            return redirect('transaksi/pembelian/tambah-transaksi/'.$purchase_id);
        }

    }

    public function tambah_cost(Request $request)
    {
        $id = id_primary();
        $purchase_id = $request->post("purchase_id");
        $cost_type_id = $request->post("cost_type_id");
        $cost = uangPecahDecimal($request->post("cost"));
        $keterangan = $request->post("keterangan");

        DB::insert("insert into purchase_costs (id,purchase_id,cost_type_id,description,cost,qty,sub_total_cost) values
        (?,?,?,?,?,'1',?)", [(string) $id, (string) $purchase_id, (string) $cost_type_id, (string) $keterangan, (string) $cost, (string) $cost]);
        $tot = DB::select("select sum(sub_total_cost) as total from purchase_costs where purchase_id=? ", [$purchase_id]);
        $total = 0;
        if(count($tot) > 0) {
            foreach($tot as $t) {
                $total = $t->total;
            }
        }
        DB::update("update purchases set total_cost = ? where id=? ", [(string) $total, (string) $purchase_id]);
        $this->hitung_ulang($purchase_id);
        return redirect('transaksi/pembelian/tambah-transaksi/'.$purchase_id);
    }

    public function hapus_cost($id)
    {

        #Hapus tabel transaksi dan transaksi_pembelian
        $p = DB::select("select * from purchase_costs where id=? ", [$id]);
        if(count($p) > 0) {
            foreach($p as $r) {
                $purchase_id = $r->purchase_id;
            }
            $where = array("id"=>$id);

            $pembelian_model = new PembelianModel();
            $pembelian_model->hapus_data("purchase_costs",$where);
            $this->hitung_ulang($purchase_id);
            return redirect('transaksi/pembelian/tambah-transaksi/'.$purchase_id);
        }

    }

    public function cetak_nota($id)
    {
        $html = '';
        $data["pembelian"] = DB::select("select purchases.*, suppliers.supplier_name from purchases, suppliers where purchases.id=? and purchases.supplier_id = suppliers.id", [$id]);
        $data["purchase_details"] = DB::select("select purchase_details.*, products.product_name from purchase_details, products where purchase_details.purchase_id=? and purchase_details.product_id = products.id", [$id]);
        $data["purchase_payments"] = DB::select("select purchase_payments.* from purchase_payments where purchase_payments.purchase_id=? ", [$id]);
        $data["purchase_costs"] = DB::select("select purchase_costs.*, cost_types.cost_name from purchase_costs, cost_types where purchase_costs.purchase_id=? and purchase_costs.cost_type_id = cost_types.id", [$id]);
        $data["purchase_details_and_payments"] = DB::select("select purchase_payments.*, purchase_payments.id as purchase_payment_id, purchase_details.*, purchase_details.id as purchase_detail_id from purchases INNER JOIN purchase_payments on purchases.id = purchase_payments.purchase_id LEFT JOIN purchase_details on purchases.id = purchase_details.purchase_id where purchases.id=?", [$id]);

        #Menampilkan halaman#
        $html .= view('admin.transaksi.pembelian-cetak-tampil', $data);
        #Menampilkan halaman#

        return $html;
    }

    public function pengirim_cari(Request $request)
    {
        $cari = trim($request->query("cari"));
        $page = $request->query("page");#Untuk Pagination
        $batas = $request->query("batas");
        $offset = ($page - 1) * $batas;
        if(!empty($cari)) {
            $query = DB::select("select * from pengirim where
            deleted_at is null and
            nama_pengirim like ? order by nama_pengirim asc
            limit ?,?
            ", ["%$cari%", (int) $offset, (int) $batas]);

            $count_filtered = count($query);
            $count_all = count(DB::select("select * from pengirim where
            deleted_at is null and
            nama_pengirim like ? order by nama_pengirim asc
            ", ["%$cari%"]));

            if(count($query) > 0) {
                $list = array();
                foreach($query as $row) {
                    $list[] = array("id"=>$row->id_pengirim, "text"=>$row->nama_pengirim);

                }
                $hasil = array("pengirim" => $list,
                    "count_filtered" => $count_all
                );
                return json_encode($hasil);
            } else {
                return "Tidak Ketemu";
            }

        } else {
            return "Tidak Valid";
        }
    }

    public function hapus(Request $request)
    {
        $id = $request->post('id_hapus');

        #Hapus tabel transaksi dan transaksi_pembelian
        $data = array("deleted_at"=>date("Y-m-d H:i:s"));
        $where = array("id"=>$id);

        $pembelian_model = new PembelianModel();
        $pembelian_model->update_data("purchases",$data,$where);

        return redirect('transaksi/pembelian');

    }

    public function update(Request $request)
    {
        $id = $request->post('id_edit');
        $bobot = $request->post('bobot_update');
        DB::update("update pembelian_timbangan set bobot=? where id_pt=? ", [(string) $bobot, (string) $id]);

        $p = DB::select("select * from pembelian_timbangan where id_pt=? ", [$id]);
        if(count($p) > 0) {

            foreach($p as $r) {
                $id_pembelian = $r->id_pembelian;
            }
            $tot = DB::select("select sum(bobot) as b from pembelian_timbangan where id_pembelian=? ", [$id_pembelian]);
            $total = 0;
            if(count($tot) > 0) {
                foreach($tot as $t) {
                    $total = $t->b;
                }
                DB::update("update pembelian set total_tonase = ? where id_pembelian=? ", [(string) $total, (string) $id_pembelian]);
            }

        }

        return redirect('transaksi/pembelian');

    }

    public function selesai(Request $request)
    {
        $id = $request->post('id_selesai');
        $this->hitung_ulang($id);
        DB::table("purchases")->where("id", $id)->update(array("status" => "Done"));

        if($request->ajax()) {
            return json_encode(array("ok" => true));
        }
        return redirect('transaksi/pembelian');
    }

    public function buka($id)
    {
        DB::table("purchases")->where("id", $id)->update(array("status" => "Processing"));
        return redirect('transaksi/pembelian/tambah-transaksi/'.$id);
    }

    /** Hitung ulang total, total_cost, grand_total, total_payments sebuah pembelian */
    private function hitung_ulang($purchase_id)
    {
        $t = DB::selectOne("SELECT
                (SELECT COALESCE(SUM(sub_total),0) FROM purchase_details WHERE purchase_id = ?) total,
                (SELECT COALESCE(SUM(sub_total_cost),0) FROM purchase_costs WHERE purchase_id = ?) cost,
                (SELECT COALESCE(SUM(paid),0) FROM purchase_payments WHERE purchase_id = ?) paid",
            [$purchase_id, $purchase_id, $purchase_id]);
        DB::table("purchases")->where("id", $purchase_id)->update(array(
            "total"          => $t->total,
            "total_cost"     => $t->cost,
            "grand_total"    => $t->total + $t->cost,
            "total_payments" => $t->paid,
        ));
    }

    public function simpan(Request $request)
    {
        $id = $request->post("id");
        $harga_satuan =$request->post("harga_satuan");
        $harga_kbk = $request->post("harga_kbk");
        $timbangan = $request->post("timbangan");

        $data = array("harga_satuan"=>$harga_satuan,"harga_kbk"=>$harga_kbk,"timbangan"=>$timbangan,"updated_at"=>date("Y-m-d H:i:s"));
        $where = array("id_pembelian"=>$id);
        $pembelian_model = new PembelianModel();
        $pembelian_model->update_data("pembelian",$data,$where);

        return redirect('transaksi/pembelian');

    }

    public function tambah(Request $request)
    {
        $id = id_primary();
        $id_pembelian = $request->post("id_pembelian");
        $bobot = $request->post("bobot");

        DB::insert("insert into pembelian_timbangan (id_pt, id_pembelian, bobot) values (?,?,?)", [(string) $id, (string) $id_pembelian, (string) $bobot]);
        $tot = DB::select("select sum(bobot) as b from pembelian_timbangan where id_pembelian=? ", [$id_pembelian]);
        $total = 0;
        if(count($tot) > 0) {
            foreach($tot as $t) {
                $total = $t->b;
            }
        }
        DB::update("update pembelian set total_tonase = ? where id_pembelian=? ", [(string) $total, (string) $id_pembelian]);

    }

    public function list_hapus(Request $request)
    {
        $id = $request->segment(3);

        $where = array("id_d_beli"=>$id);

        $pembelian_d_model = new PembelianDModel();
        $pembelian_d_model->hapus_data("pembelian_d",$where);

        #update total
        $id_pembelian = $request->segment(4);
        $pembelian_model = new PembelianModel();
        $t = $pembelian_model->cari_total($id_pembelian);
        if(count($t) > 0) {
            foreach($t as $h) {
                $total = $h->total;
            }
        } else {
            $total = 0;
        }
        $data = array("total"=>$total);
        $where = array("id_pembelian"=>$id_pembelian);
        $pembelian_model->update_data("pembelian",$data,$where);

        return redirect('transaksi/pembelian/input/'.enkripsi_url()->encode($id_pembelian));

    }

    public function cetak(Request $request)
    {
        $html = '';
        $id = enkripsi_url()->decode($request->segment(4));
        $pembelian_model = new PembelianModel();

        $data["pembelian"] = $pembelian_model->tampil_data_edit($id);
        $data["keranjang"] = DB::select("select pembelian_d.* from pembelian_d where
        pembelian_d.id_pembelian=? ", [$id]);
        $html .= view('admin.transaksi.pembelian-cetak', $data);

        return $html;
    }

    public function simpan_pembayaran(Request $request)
    {
        #-----Simpan Pembayaran------#
        $pembelian_model = new PembelianModel();
        $id_bayar = $request->post('id_bayar');
        $tanggal = tgl_pecah($request->post('tanggal'));
        $bayar = uangPecah($request->post('bayar'));
        $total_tagihan = uangPecah($request->post('total_pembelian'));

        $id_pb = id_primary();
        $data = array("id_pb"=>$id_pb,
            "id_pembelian"=>$id_bayar,
            "tanggal"=>$tanggal,
            "bayar"=>$bayar
        );
        $pembelian_model->simpan_data("pembelian_bayar",$data);
        #-----Simpan Pembayaran------#

        #-----Kontrol Pelunasan------#
        $total_bayar = 0;
        $t = DB::select("select sum(bayar) as b  from pembelian_bayar where id_pembelian=? ", [$id_bayar]);
        if(count($t) > 0) {
            foreach($t as $r) {
                $total_bayar = $r->b;
            }
        }
        if($total_bayar >= $total_tagihan) {
            DB::update("update pembelian set status_bayar='Lunas' where id_pembelian=? ", [(string) $id_bayar]);
        } else {
            DB::update("update pembelian set status_bayar='Belum Lunas' where id_pembelian=? ", [(string) $id_bayar]);
        }
        #-----Kontrol Pelunasan-----#

    }

    public function riwayat_pembayaran($id)
    {
        $html = '';
        $data["pembelian"] = DB::select("select purchases.*, suppliers.supplier_name from purchases, suppliers where purchases.id = ? and purchases.supplier_id = suppliers.id", [$id]);
        $data["pembayaran"] = DB::select("select * from purchase_payments where purchase_id = ? order by date asc, created_at asc", [$id]);
        $html .= view('admin.transaksi.pembelian-history-pembayaran-tampil', $data);

        return $html;
    }
}
