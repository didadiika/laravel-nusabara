<?php

namespace App\Http\Controllers;

use App\Models\GajiModel;
use App\Models\InvoiceModel;
use App\Models\PembelianDModel;
use App\Models\PembelianModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GajiController extends Controller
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
        $html .= view('admin.transaksi.gaji-karyawan');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $gaji_model = new GajiModel();
        $d = $gaji_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {
            /* Ambil akumulasi pembayaran */

            /* -------------------------------------------------- */

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = tgl_pecah($r->tanggal);
            $sub_array[] = e($r->keterangan);
            $sub_array[] = uang($r->total);

            if($r->status == "Proses") {
                $sub_array[] = '<span class="badge btn-warning">Proses</span>';

                $sub_array[] = '
                    <div class="btn-group">
                    <button type="button" class="btn btn-default">Pilih</button>
                    <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                        <span class="caret"></span>
                        <span class="sr-only">Toggle Dropdown</span>
                    </button>
                        <ul class="dropdown-menu" role="menu">
                        <li><a href="'.base_url('transaksi/gaji-karyawan/tambah-gaji/'.$r->id_ka).'">Tambah Gaji</a></li>
                        <li><a href="javascript:;" class="item_hapus" data="'.e($r->id_ka).'" >Hapus</a></li>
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
                        <li><a href="'.base_url('transaksi/gaji-karyawan/tambah-gaji/'.$r->id_ka).'">Lihat</a></li>
                        <li><a href="'.base_url('transaksi/gaji-karyawan/cetak/'.$r->id_ka).'" target="_blank">Cetak</a></li>
                        <li><a href="javascript:;" class="item_hapus" data="'.e($r->id_ka).'" >Hapus</a></li>
                        </ul>
                    </div>';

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
            "recordsTotal" 		=> $gaji_model->get_all_data(),
            "recordsFiltered" 	=> $gaji_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function tambah_gaji($id)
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
            $g = 0;
            $ga = DB::select("select * from sistem_setting ");
            if(count($ga) > 0) {
                foreach($ga as $r) {
                    $g = $r->gaji_karyawan;
                }
            }
            $pembelian_model = new PembelianModel();
            $data["gaji"] = DB::select("select * from karyawan_abs where id_ka=? ", [$id]);
            $data["karyawan"] = DB::select("select * from karyawan_abs_d, karyawan where karyawan_abs_d.id_ka=? and
        karyawan_abs_d.id_karyawan = karyawan.id_karyawan order by karyawan_abs_d.created_at asc", [$id]);
            $data["kar"] = DB::select("select * from karyawan where deleted_at is null order by nama_karyawan");
            if(count($data["gaji"]) > 0) {
                foreach($data["gaji"] as $r) {
                    $status = $r->status;
                }
            }
            $data["status"] = $status;
            $data["setting_gaji"] = (int)$g;
            $html .= view('admin.transaksi.gaji-karyawan-inputing', $data);
        }
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function buat(Request $request)
    {

        $tanggal = tgl_pecah($request->post("tanggal"));
        $keterangan = $request->post("keterangan");

        $id = id_primary();
        $data = array("id_ka"=>$id,"tanggal"=>$tanggal,"keterangan"=>$keterangan,"status"=>"Proses");
        $gaji_model = new GajiModel();
        $gaji_model->simpan_data("karyawan_abs",$data);

        #return redirect('data/pengirim');

    }

    public function cetak_nota($id)
    {
        $html = '';

        $data["invoice"] = DB::select("select * from invoice, pelanggan where invoice.id_pelanggan = pelanggan.id_pelanggan and
        invoice.id_invoice=? and
        invoice.status='Selesai' and
        invoice.deleted_at is null ", [$id]);
        $data["barang"] = DB::select("select * from invoice_d where id_invoice=? order by created_at asc", [$id]);
        $data["rekening"] = DB::select("select * from rekening order by id_rekening desc");

        #Menampilkan halaman#
        $html .= view('admin.transaksi.invoice-cetak-tampil', $data);
        #Menampilkan halaman#

        return $html;
    }

    public function surat_jalan($id)
    {
        $html = '';

        $data["invoice"] = DB::select("select * from invoice, pelanggan where invoice.id_pelanggan = pelanggan.id_pelanggan and
        invoice.id_invoice=? and
        invoice.status='Selesai' and
        invoice.deleted_at is null ", [$id]);
        $data["barang"] = DB::select("select * from invoice_d where id_invoice=? order by created_at asc", [$id]);
        $data["rekening"] = DB::select("select * from rekening order by id_rekening desc");

        #Menampilkan halaman#
        $html .= view('admin.transaksi.invoice-surat-jalan-tampil', $data);
        #Menampilkan halaman#

        return $html;
    }

    public function pelanggan_cari(Request $request)
    {
        $cari = trim($request->query("cari"));
        $page = $request->query("page");#Untuk Pagination
        $batas = $request->query("batas");
        $offset = ($page - 1) * $batas;
        if(!empty($cari)) {
            $query = DB::select("select * from pelanggan where
            deleted_at is null and
            nama_pelanggan like ? order by nama_pelanggan asc
            limit ?,?
            ", ["%$cari%", (int) $offset, (int) $batas]);

            $count_filtered = count($query);
            $count_all = count(DB::select("select * from pelanggan where
            deleted_at is null and
            nama_pelanggan like ? order by nama_pelanggan asc
            ", ["%$cari%"]));

            if(count($query) > 0) {
                $list = array();
                foreach($query as $row) {
                    $list[] = array("id"=>$row->id_pelanggan, "text"=>$row->nama_pelanggan);

                }
                $hasil = array("pelanggan" => $list,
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
        #Hapus tabel transaksi dan transaksi_abs
        $p = DB::select("select * from transaksi_abs where id_ka=? ", [$id]);
        if(count($p) > 0) {
            foreach($p as $r) {
                DB::delete("delete from transaksi where id_transaksi=? ", [(string) $r->id_transaksi]);
            }
            DB::delete("delete from transaksi_abs where id_ka=? ", [(string) $id]);
        }
        #Hapus Tabel karyawan_abs
        $where = array("id_ka"=>$id);

        $gaji_model = new GajiModel();
        $gaji_model->hapus_data("karyawan_abs",$where);

        return redirect('transaksi/gaji-karyawan');

    }

    public function hapus_barang(Request $request)
    {
        $id = $request->post('id_hapus');

        $p = DB::select("select * from invoice_d where id_id=? ", [$id]);
        if(count($p) > 0) {

            foreach($p as $r) {
                $id_ka = $r->id_ka;
            }

            DB::delete("delete from invoice_d where id_id=? ", [(string) $id]);

            $tot = DB::select("select sum(sub_total) as b, sum(qty) as q from invoice_d where id_invoice=? ", [$id_ka]);
            $total = 0;
            $total_tonase = 0;
            if(count($tot) > 0) {
                foreach($tot as $t) {
                    $total = $t->b;
                    $total_tonase = $t->q;
                }
                DB::update("update invoice set total_tonase=?,total= ? where id_invoice=? ", [(string) $total_tonase, (string) $total, (string) $id_ka]);
            }

        }

        return redirect('transaksi/pembelian');

    }

    public function update()
    {

    }

    /** Tombol Simpan pada halaman tambah gaji (rincian sudah tersimpan lewat tambah()) */
    public function simpan()
    {
        return redirect('transaksi/gaji-karyawan');
    }

    public function selesai(Request $request)
    {
        $id = $request->post('id_selesai');

        $data = array("status"=>"Selesai");
        $where = array("id_ka"=>$id);

        $gaji_model = new GajiModel();
        $gaji_model->update_data("karyawan_abs",$data,$where);

        $p = DB::select("select * from karyawan_abs where id_ka=? ", [$id]);
        if(count($p) > 0) {
            foreach($p as $r) {
                $tanggal = $r->tanggal;
                $gaji = $r->total;
                $keterangan = $r->keterangan;
            }
            #-------------------------------------------------------------------#
            #Insert pengeluaran GAJI ke tabel transaksi
            $id_transaksi = id_primary();
            $keterangan = "GAJI KARYAWAN :".$keterangan;
            $data = array("id_transaksi"=>$id_transaksi,
                "nota"=>NULL,
                "tanggal"=>$tanggal,
                "keterangan"=>$keterangan,
                "debit"=>0,
                "kredit"=>$gaji,
                "jenis"=>"Pengeluaran"
            );
            $gaji_model->simpan_data("transaksi",$data);
            #Insert ke tabel transaksi_abs
            $data = array("id_ta"=>id_primary(),
                "id_ka"=>$id,
                "id_transaksi"=>$id_transaksi
            );
            $gaji_model->simpan_data("transaksi_abs",$data);
        }

        return redirect('transaksi/invoice');

    }

    public function tambah(Request $request)
    {

        $id_ka = $request->post("id_ka");
        $jml = $request->post("jml");
        $items = $request->post("items");
        $qty = $request->post("qty");
        $gaji = $request->post("gaji");
        $potongan = $request->post("potongan");
        $sub_total = $request->post("sub_total");

        DB::delete("delete from karyawan_abs_d where id_ka=? ", [(string) $id_ka]);
        foreach($items as $id => $data) {
            $id_kad = id_primary();
            $id_karyawan = $data['id'];
            $qty = $data['qty'];
            $gaji = uangPecah($data['gaji']);
            $potongan = uangPecah($data['potongan']);
            $sub_total = $qty * $gaji - $potongan;

            DB::insert("insert into karyawan_abs_d (id_kad,id_ka,id_karyawan,qty,gaji,potongan,sub_total) values (?,?,?,?,?,?,?) ", [(string) $id_kad, (string) $id_ka, (string) $id_karyawan, (string) $qty, (string) $gaji, (string) $potongan, (string) $sub_total]);
            $tot = DB::select("select sum(sub_total) as b from karyawan_abs_d where id_ka=? ", [$id_ka]);
            $total = 0;
            if(count($tot) > 0) {
                foreach($tot as $t) {
                    $total = $t->b;
                }
                DB::update("update karyawan_abs set total=? where id_ka=? ", [(string) $total, (string) $id_ka]);
            }
        }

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

    public function cetak($id)
    {
        $html = '';
        $gaji_model = new GajiModel();

        $data["gaji"] = DB::select("select * from karyawan_abs where id_ka=? ", [$id]);
        $data["karyawan"] = DB::select("select * from karyawan_abs_d, karyawan where karyawan_abs_d.id_ka=? and karyawan_abs_d.id_karyawan = karyawan.id_karyawan
        order by karyawan.nama_karyawan asc ", [$id]);
        $html .= view('admin.transaksi.gaji-karyawan-cetak', $data);

        return $html;
    }

    public function simpan_pembayaran(Request $request)
    {
        #-----Simpan Pembayaran------#
        $invoice_model = new InvoiceModel();
        $id_bayar = $request->post('id_bayar');
        $tanggal = tgl_pecah($request->post('tanggal'));
        $bayar = uangPecah($request->post('bayar'));
        $total_tagihan = uangPecah($request->post('total_invoice'));

        $id_ib = id_primary();
        $data = array("id_ib"=>$id_ib,
            "id_invoice"=>$id_bayar,
            "tanggal"=>$tanggal,
            "bayar"=>$bayar
        );
        $invoice_model->simpan_data("invoice_bayar",$data);
        #-----Simpan Pembayaran------#

        #-----Kontrol Pelunasan------#
        $total_bayar = 0;
        $t = DB::select("select sum(bayar) as b  from invoice_bayar where id_invoice=? and deleted_at is null ", [$id_bayar]);
        if(count($t) > 0) {
            foreach($t as $r) {
                $total_bayar = $r->b;
            }
        }
        if($total_bayar >= $total_tagihan) {
            DB::update("update invoice set status_bayar='Lunas' where id_invoice=? ", [(string) $id_bayar]);
        } else {
            DB::update("update invoice set status_bayar='Belum Lunas' where id_invoice=? ", [(string) $id_bayar]);
        }
        #-----Kontrol Pelunasan-----#

    }

    public function hapus_pembayaran(Request $request)
    {
        #-----Hapus Pembayaran------#
        $invoice_model = new InvoiceModel();
        $id_hapus = $request->post('id_hapus');
        $id_ka = $request->post('id_invoice');

        $data = array("deleted_at"=>date("Y-m-d H:i:s")
        );
        $where = array("id_ib"=>$id_hapus);
        $invoice_model->update_data("invoice_bayar",$data,$where);
        #-----Hapus Pembayaran------#

        #-----Kontrol Pelunasan------#
        $total_tagihan = DB::table('invoice')->where('id_invoice', $id_ka)->value('total');
        $total_bayar = 0;
        $t = DB::select("select sum(bayar) as b  from invoice_bayar where id_invoice=? and deleted_at is null ", [$id_ka]);
        if(count($t) > 0) {
            foreach($t as $r) {
                $total_bayar = $r->b;
            }
        }
        if($total_bayar >= $total_tagihan) {
            DB::update("update invoice set status_bayar='Lunas' where id_invoice=? ", [(string) $id_ka]);
        } else {
            DB::update("update invoice set status_bayar='Belum Lunas' where id_invoice=? ", [(string) $id_ka]);
        }
        #-----Kontrol Pelunasan-----#
    }

    public function riwayat_pembayaran($id)
    {
        $html = '';
        $invoice_model = new InvoiceModel();

        $data["invoice"] = DB::select("select * from invoice, pelanggan where invoice.id_invoice=? and invoice.id_pelanggan = pelanggan.id_pelanggan", [$id]);
        $data["pembayaran"] = DB::select("select * from invoice_bayar where id_invoice=? and deleted_at is null order by tanggal asc, created_at asc", [$id]);
        $html .= view('admin.transaksi.invoice-history-pembayaran-tampil', $data);

        return $html;
    }
}
