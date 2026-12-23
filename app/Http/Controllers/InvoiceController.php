<?php

namespace App\Http\Controllers;

use App\Models\InvoiceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /** Daftar invoice lama sudah diganti menu Penjualan */
    public function index()
    {
        return redirect('transaksi/penjualan');
    }

    /** Isi barang kini lewat detail Penjualan */
    public function tambah_barang($id)
    {
        return redirect('transaksi/penjualan/detail/'.$id);
    }

    public function cetak_nota($id)
    {
        $html = '';

        $data["invoice"] = DB::select("select * from invoice, pelanggan where invoice.id_pelanggan = pelanggan.id_pelanggan and
        invoice.id_invoice=? and
        invoice.status='Selesai' and
        invoice.deleted_at is null ", [$id]);
        $data["barang"] = DB::select("select * from invoice_d where id_invoice=? order by created_at asc", [$id]);
        $data["rekening"] = DB::select("select * from rekening, rekening_bank where selected='1' and rekening_bank.id_bank = rekening.id_bank");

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
            $query = DB::select("select * from customers where
            deleted_at is null and
            customer_name like ? order by customer_name asc
            limit ?,?
            ", ["%$cari%", (int) $offset, (int) $batas]);

            $count_filtered = count($query);
            $count_all = count(DB::select("select * from customers where
            deleted_at is null and
            customer_name like ? order by customer_name asc
            ", ["%$cari%"]));

            if(count($query) > 0) {
                $list = array();
                foreach($query as $row) {
                    $list[] = array("id"=>$row->id, "text"=>$row->customer_name);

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

    public function supplier_cari(Request $request)
    {
        $cari = trim($request->query("cari"));
        $page = $request->query("page");#Untuk Pagination
        $batas = $request->query("batas");
        $offset = ($page - 1) * $batas;
        if(!empty($cari)) {
            $query = DB::select("select * from suppliers where
            deleted_at is null and
            supplier_name like ? order by supplier_name asc
            limit ?,?
            ", ["%$cari%", (int) $offset, (int) $batas]);

            $count_filtered = count($query);
            $count_all = count(DB::select("select * from suppliers where
            deleted_at is null and
            supplier_name like ? order by supplier_name asc
            ", ["%$cari%"]));

            if(count($query) > 0) {
                $list = array();
                foreach($query as $row) {
                    $list[] = array("id"=>$row->id, "text"=>$row->supplier_name);

                }
                $hasil = array("suppliers" => $list,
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

    public function barang_cari(Request $request)
    {
        $cari = trim($request->query("cari"));
        $page = $request->query("page");#Untuk Pagination
        $batas = $request->query("batas");
        $offset = ($page - 1) * $batas;
        if(!empty($cari)) {
            $query = DB::select("select * from products where
            deleted_at is null and
            product_name like ? order by product_name asc
            limit ?,?
            ", ["%$cari%", (int) $offset, (int) $batas]);

            $count_filtered = count($query);
            $count_all = count(DB::select("select * from products where
            deleted_at is null and
            product_name like ? order by product_name asc
            ", ["%$cari%"]));

            if(count($query) > 0) {
                $list = array();
                foreach($query as $row) {
                    $list[] = array("id"=>$row->id, "text"=>$row->product_name);

                }
                $hasil = array("products" => $list,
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

    public function selesai(Request $request)
    {
        $id = $request->post('id_selesai');

        $data = array("status"=>"Selesai");
        $where = array("id_invoice"=>$id);

        $invoice_model = new InvoiceModel();
        $invoice_model->update_data("invoice",$data,$where);

        $p = DB::select("select * from invoice where id_invoice=? ", [$id]);
        if(count($p) > 0) {
            foreach($p as $r) {
                $tanggal = $r->tanggal;
                $no_polisi = $r->no_polisi;
                $pembayaran_kuli = $r->total_tonase * $r->harga_kbk;
            }
            #-------------------------------------------------------------------#
            #Insert pengeluaran KULI ANGKUT ke tabel transaksi
            $id_transaksi = id_primary();
            $keterangan = "Pembayaran Kuli Angkut (".$no_polisi.")";
            $data = array("id_transaksi"=>$id_transaksi,
                "nota"=>NULL,
                "tanggal"=>$tanggal,
                "keterangan"=>$keterangan,
                "debit"=>0,
                "kredit"=>$pembayaran_kuli,
                "jenis"=>"Pengeluaran"
            );
            $invoice_model->simpan_data("transaksi",$data);
            #Insert ke tabel transaksi_invoice
            $data = array("id_ti"=>id_primary(),
                "id_invoice"=>$id,
                "id_transaksi"=>$id_transaksi
            );
            $invoice_model->simpan_data("transaksi_invoice",$data);
        }

        return redirect('transaksi/invoice');

    }

    /** Biaya kini diisi per muatan di detail Penjualan */
    public function tambah_pengeluaran($id)
    {
        return redirect('transaksi/penjualan/detail/'.$id);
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
        $id_invoice = $request->post('id_invoice');

        $data = array("deleted_at"=>date("Y-m-d H:i:s")
        );
        $where = array("id_ib"=>$id_hapus);
        $invoice_model->update_data("invoice_bayar",$data,$where);
        #-----Hapus Pembayaran------#

        #-----Kontrol Pelunasan------#
        $total_tagihan = DB::table('invoice')->where('id_invoice', $id_invoice)->value('total');
        $total_bayar = 0;
        $t = DB::select("select sum(bayar) as b  from invoice_bayar where id_invoice=? and deleted_at is null ", [$id_invoice]);
        if(count($t) > 0) {
            foreach($t as $r) {
                $total_bayar = $r->b;
            }
        }
        if($total_bayar >= $total_tagihan) {
            DB::update("update invoice set status_bayar='Lunas' where id_invoice=? ", [(string) $id_invoice]);
        } else {
            DB::update("update invoice set status_bayar='Belum Lunas' where id_invoice=? ", [(string) $id_invoice]);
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
