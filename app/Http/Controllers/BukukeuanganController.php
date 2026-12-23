<?php

namespace App\Http\Controllers;

use App\Models\PembelianDModel;
use App\Models\TransaksiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukukeuanganController extends Controller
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
        $html .= view('admin.transaksi.buku-keuangan');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $transaksi_model = new TransaksiModel();
        $d = $transaksi_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = tgl_pecah($r->tanggal);
            $sub_array[] = e($r->keterangan);
            $sub_array[] = uang($r->debit);
            $sub_array[] = uang($r->kredit);
            $sub_array[] = e($r->jenis);
            if($r->jenis == "Kas Masuk" || $r->jenis == "Kas Keluar") {
                $sub_array[] = '
                    <div class="btn-group">
                    <button type="button" class="btn btn-default">Pilih</button>
                    <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                        <span class="caret"></span>
                        <span class="sr-only">Toggle Dropdown</span>
                    </button>
                        <ul class="dropdown-menu" role="menu">
                        <li><a href="javascript:;" class="item_hapus" data="'.e($r->id_transaksi).'" >Hapus</a></li>
                        </ul>
                    </div>';
            } else {
                $sub_array[] = '';
            }

            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $transaksi_model->get_all_data(),
            "recordsFiltered" 	=> $transaksi_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function hapus(Request $request)
    {
        $id = $request->post('id');
        $where = array("id_transaksi"=>$id);

        $transaksi_model = new TransaksiModel();
        $transaksi_model->hapus_data("transaksi",$where);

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

    public function simpan(Request $request)
    {
        $id = id_primary();
        $debit = uangPecah($request->post("debit"));
        $kredit = uangPecah($request->post("kredit"));
        $keterangan = $request->post("keterangan");
        $tanggal = tgl_pecah($request->post("tanggal"));
        $jenis = ($debit > 0) ? "Kas Masuk" : "Kas Keluar" ;

        $data = array("id_transaksi"=>$id,"tanggal"=>$tanggal,"keterangan"=>$keterangan,"debit"=>$debit,"kredit"=>$kredit,"jenis"=>$jenis);
        $transaksi_model = new TransaksiModel();
        $transaksi_model->simpan_data("transaksi",$data);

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
        $transaksi_model = new TransaksiModel();
        $t = $transaksi_model->cari_total($id_pembelian);
        if(count($t) > 0) {
            foreach($t as $h) {
                $total = $h->total;
            }
        } else {
            $total = 0;
        }
        $data = array("total"=>$total);
        $where = array("id_pembelian"=>$id_pembelian);
        $transaksi_model->update_data("pembelian",$data,$where);

        return redirect('transaksi/pembelian/input/'.enkripsi_url()->encode($id_pembelian));

    }

    public function cetak(Request $request)
    {
        $html = '';
        $id = enkripsi_url()->decode($request->segment(4));
        $transaksi_model = new TransaksiModel();

        $data["pembelian"] = $transaksi_model->tampil_data_edit($id);
        $data["keranjang"] = DB::select("select pembelian_d.* from pembelian_d where
        pembelian_d.id_pembelian=? ", [$id]);
        $html .= view('admin.transaksi.pembelian-cetak', $data);

        return $html;
    }
}
