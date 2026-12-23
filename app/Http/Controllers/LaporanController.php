<?php

namespace App\Http\Controllers;

use App\Models\SalesModel;
use App\Models\TransaksiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {

    }

    /* ==================================================================
     *  Helper
     * ================================================================*/
    private function header()
    {
        $html = '';
        $html .= view('admin.template.header');
        $html .= view('admin.template.menu');

        return $html;
    }

    /** "dd-mm-yyyy" -> "yyyy-mm-dd" (default: hari ini) */
    private function tanggal($nilai, $default = NULL)
    {
        if(preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', trim((string)$nilai), $m)) {
            return $m[3]."-".$m[2]."-".$m[1];
        }
        return $default ?: date("Y-m-d");
    }

    private function nama_customer($id)
    {
        if($id == "*" || $id == "") {
            return "Semua Pabrik";
        }
        $r = DB::table("customers")->where("id", $id)->first();
        return $r ? $r->customer_name : "-";
    }

    /* ==================================================================
     *  LAPORAN PENJUALAN (format arang.pdf)
     * ================================================================*/
    public function laporan_penjualan()
    {
        $html = '';
        $data["pelanggan"] = DB::table("customers")->whereNull("deleted_at")->orderBy("customer_name", "ASC")->get();
        $html .= $this->header();
        $html .= view('admin.laporan.laporan-penjualan', $data);
        $html .= view('admin.template.footer');

        return $html;
    }

    public function laporan_penjualan_tampil(Request $request)
    {
        $html = '';
        $sales_model = new SalesModel();
        $customer_id  = $request->post("id_pelanggan") ?: "*";
        $status_bayar = $request->post("status_bayar") ?: "*";
        $dari   = $this->tanggal($request->post("dari"), date("Y-m-01"));
        $sampai = $this->tanggal($request->post("sampai"));

        $data["sales"]  = $sales_model->laporan_penjualan($dari, $sampai, $customer_id, $status_bayar);
        $data["judul"]  = "LAPORAN PENJUALAN (PENGIRIMAN PABRIK)";
        $data["filter"] = array(
            "Periode" => tgl_indo($dari)." s/d ".tgl_indo($sampai),
            "Pabrik"  => $this->nama_customer($customer_id),
            "Status Pembayaran" => $status_bayar == "*" ? "Semua" : $status_bayar,
        );
        $headers = array();
        $data["excel"]  = ($request->post("format") == "excel");
        if($data["excel"]) {
            $headers = array(
                "Content-Type" => "application/vnd.ms-excel; charset=utf-8",
                "Content-Disposition" => "attachment; filename=Laporan-Penjualan-".$dari."_".$sampai.".xls",
            );
        }
        $html .= view('admin.laporan.laporan-penjualan-pabrik-tampil', $data);

        return response($html, 200, $headers);
    }

    /* ==================================================================
     *  LAPORAN PIUTANG PABRIK
     * ================================================================*/
    public function laporan_piutang()
    {
        $html = '';
        $data["pelanggan"] = DB::table("customers")->whereNull("deleted_at")->orderBy("customer_name", "ASC")->get();
        $html .= $this->header();
        $html .= view('admin.laporan.laporan-piutang', $data);
        $html .= view('admin.template.footer');

        return $html;
    }

    public function laporan_piutang_tampil(Request $request)
    {
        $html = '';
        $sales_model = new SalesModel();
        $customer_id = $request->post("id_pelanggan") ?: "*";
        $per_tanggal = $this->tanggal($request->post("per_tanggal"));

        $data["piutang"]  = $sales_model->laporan_piutang($customer_id, $per_tanggal);
        $data["belum"]    = $sales_model->belum_ditimbang($customer_id);
        $data["pabrik"]   = $this->nama_customer($customer_id);
        $data["per_tanggal"] = $per_tanggal;
        $html .= view('admin.laporan.laporan-piutang-tampil', $data);

        return $html;
    }

    /* ==================================================================
     *  LAPORAN PEMBELIAN (hutang ke pemasok)
     * ================================================================*/
    public function laporan_pembelian()
    {
        $html = '';
        $data["suppliers"] = DB::table("suppliers")->whereNull("deleted_at")->orderBy("supplier_name", "ASC")->get();
        $html .= $this->header();
        $html .= view('admin.laporan.laporan-pembelian', $data);
        $html .= view('admin.template.footer');

        return $html;
    }

    public function laporan_pembelian_tampil(Request $request)
    {
        $html = '';
        $supplier_id = $request->post("supplier_id") ?: "*";
        $dari   = $this->tanggal($request->post("dari"), date("Y-m-01"));
        $sampai = $this->tanggal($request->post("sampai"));

        $sql = "SELECT purchases.*, suppliers.supplier_name,
                    (SELECT COALESCE(SUM(qty),0)  FROM purchase_details WHERE purchase_id = purchases.id) AS total_kg,
                    (SELECT COALESCE(SUM(bags),0) FROM purchase_details WHERE purchase_id = purchases.id) AS total_bags,
                    (SELECT COALESCE(SUM(sub_total),0) FROM purchase_details WHERE purchase_id = purchases.id) AS total_beli,
                    (SELECT COALESCE(SUM(sub_total_cost),0) FROM purchase_costs WHERE purchase_id = purchases.id) AS total_biaya,
                    (SELECT COALESCE(SUM(paid),0) FROM purchase_payments WHERE purchase_id = purchases.id) AS total_bayar
                FROM purchases
                JOIN suppliers ON suppliers.id = purchases.supplier_id
                WHERE purchases.deleted_at IS NULL
                  AND DATE(COALESCE(purchases.date, purchases.created_at)) BETWEEN ? AND ?";
        $param = array($dari, $sampai);
        if($supplier_id != "*") {
            $sql .= " AND purchases.supplier_id = ?";
            $param[] = $supplier_id;
        }
        $sql .= " ORDER BY COALESCE(purchases.date, purchases.created_at) ASC";
        $data["pembelian"] = DB::select($sql, $param);

        $nama = "Semua Pemasok";
        if($supplier_id != "*") {
            $r = DB::table("suppliers")->where("id", $supplier_id)->first();
            $nama = $r ? $r->supplier_name : "-";
        }
        $data["filter"] = array("Periode" => tgl_indo($dari)." s/d ".tgl_indo($sampai), "Pemasok" => $nama);
        $html .= view('admin.laporan.laporan-pembelian-tampil', $data);

        return $html;
    }

    public function laporan_buku_keuangan()
    {
        $html = '';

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
        $html .= view('admin.laporan.laporan-buku-keuangan');
        $html .= view('admin.template.footer');

        return $html;
    }

    public function laporan_buku_keuangan_tampil(Request $request)
    {
        $html = '';
        $dari = $request->post("dari");
        $sampai = $request->post("sampai");
        $nama_bulan = array(1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
        $data["lap"] = array(
            "dari"=>substr($dari,0,2)."-".$nama_bulan[(int)substr($dari,3,2)]."-".substr($dari,6,4),
            "sampai"=>substr($sampai,0,2)."-".$nama_bulan[(int)substr($sampai,3,2)]."-".substr($sampai,6,4));
        $transaksi_model = new TransaksiModel();

        $data["gaji"] = DB::select("select * from transaksi where
        (transaksi.tanggal between ? and ? ) and
        transaksi.deleted_at is null order by transaksi.tanggal asc, transaksi.created_at asc", [tgl_pecah($dari), tgl_pecah($sampai)]);
        $t = DB::select("select sum(debit) as db, sum(kredit) as kr from transaksi where
        transaksi.tanggal < ? and
        transaksi.deleted_at is null ", [tgl_pecah($dari)]);

        $saldo_awal = 0;

        if(count($t) > 0) {
            foreach($t as $r) {
                $saldo_db = $r->db;
                $saldo_kr = $r->kr;
            }
            $saldo_awal = $saldo_db - $saldo_kr;
        }
        $data["saldo"] = $saldo_awal;

        #Menampilkan halaman#
        $html .= view('admin.laporan.laporan-buku-keuangan-tampil', $data);
        #Menampilkan halaman#

        return $html;
    }

    public function get_pengirim()
    {
        return "<label for='ProductCode'>Pilih Pengirim</label>"
            ."<select class='js-example-basic-multiple  form-control' name='pengirim[]' multiple='multiple' required>"
            ."</select>";
    }
}
