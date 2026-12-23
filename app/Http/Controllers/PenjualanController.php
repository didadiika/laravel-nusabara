<?php

namespace App\Http\Controllers;

use App\Models\SalesModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Transaksi Penjualan = Pengiriman arang ke pabrik.
 *
 * Alur:
 *  1. Buat penjualan (pabrik, tanggal kirim, no nota/surat jalan)
 *  2. Isi muatan per pemasok (karung, kg, harga beli, biaya muat, ekspedisi, lain-lain)
 *  3. Isi hasil pabrik (timbangan pabrik, potongan kadar air & abu, harga pabrik, fee/kg)
 *  4. Catat pembayaran dari pabrik (DP / Pelunasan)
 *  5. Tandai Selesai
 */
class PenjualanController extends Controller
{
    public function __construct(protected SalesModel $sales_model)
    {
    }

    /* ---------------------------------------------------------------- */
    private function header()
    {
        $html = '';
        $html .= view('admin.template.header');
        $html .= view('admin.template.menu');

        return $html;
    }

    /** Ubah input angka format Indonesia ("1.250.000" / "825,87") menjadi float */
    private function angka($nilai)
    {
        $nilai = trim((string)$nilai);
        if($nilai === "") {
            return 0;
        }
        return (float) uangPecahDecimal($nilai);
    }

    /** Ubah "dd-mm-yyyy" menjadi "yyyy-mm-dd"; NULL bila kosong/tidak valid */
    private function tanggal($nilai)
    {
        $nilai = trim((string)$nilai);
        if(preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $nilai, $m)) {
            return $m[3]."-".$m[2]."-".$m[1];
        }
        return NULL;
    }

    /** Ambil penjualan; tampilkan 404 bila tidak ada */
    private function ambil($id)
    {
        $s = $this->sales_model->get_sale($id);
        if(!$s) {
            abort(404);
        }
        return $s;
    }

    /** Tolak perubahan bila status sudah Selesai */
    private function cek_bisa_edit($s)
    {
        if($s->status == "Done") {
            session()->flash("pesan_error", "Penjualan sudah berstatus Selesai. Klik \"Buka Kembali\" untuk mengubah data.");
            redirect("transaksi/penjualan/detail/".$s->id)->throwResponse();
        }
    }

    /* ----------------------------- DAFTAR ----------------------------- */
    public function index()
    {
        $html = '';
        $data["customers"] = DB::table("customers")->whereNull("deleted_at")->orderBy("customer_name", "ASC")->get();
        $html .= $this->header();
        $html .= view('admin.transaksi.penjualan', $data);
        $html .= view('admin.template.footer');

        return $html;
    }

    public function tampil(Request $request)
    {
        $start = (int) $request->query("start", 0);
        $no = $start + 1;
        $data = array();
        foreach($this->sales_model->make_datatables() as $r) {
            $detail_url = base_url("transaksi/penjualan/detail/".$r->id);
            $cetak_url  = base_url("transaksi/penjualan/cetak/".$r->id);

            if($r->factory_weight > 0) {
                $laba = '<span class="'.($r->profit < 0 ? 'text-red' : 'text-green').'"><b>'.uang($r->profit).'</b></span>';
                $timbang = number_format($r->factory_weight, 0, ',', '.');
            } else {
                $laba = '<span class="text-muted">-</span>';
                $timbang = '<span class="label label-default">Belum ditimbang</span>';
            }

            $status = $r->status == "Done" ? '<span class="label label-primary">Selesai</span>' : '<span class="label label-warning">Proses</span>';
            $bayar  = $r->payment_status == "Lunas" ? '<span class="label label-success">Lunas</span>' : '<span class="label label-danger">Belum Lunas</span>';

            $data[] = array(
                $no++,
                $r->date ? date("d-m-Y", strtotime($r->date)) : "-",
                $r->sale_uid === null ? null : e($r->sale_uid),
                e($r->customer_name),
                number_format($r->total_kg, 0, ',', '.'),
                $timbang,
                uang($r->net_payment),
                $laba,
                $status." ".$bayar,
                '<div class="btn-group">
                    <a href="'.$detail_url.'" class="btn btn-sm btn-primary"><i class="fa fa-folder-open"></i> Buka</a>
                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown"><span class="caret"></span></button>
                    <ul class="dropdown-menu dropdown-menu-right" role="menu">
                        <li><a href="'.$cetak_url.'" target="_blank"><i class="fa fa-print"></i> Cetak</a></li>
                        <li><a href="javascript:;" class="item_hapus" data="'.$r->id.'" nama="'.e($r->customer_name." ".$r->sale_uid).'"><i class="fa fa-trash"></i> Hapus</a></li>
                    </ul>
                </div>'
            );
        }

        return json_encode(array(
            "draw"            => (int) $request->query("draw", 0),
            "recordsTotal"    => $this->sales_model->get_all_data(),
            "recordsFiltered" => $this->sales_model->get_filtered_data(),
            "data"            => $data
        ));
    }

    public function buat(Request $request)
    {
        $customer_id = $request->post("customer_id");
        if(!$customer_id) {
            session()->flash("pesan_error", "Pabrik wajib dipilih.");
            return redirect("transaksi/penjualan");
        }
        $id = id_primary();
        $this->sales_model->simpan_data("sales", array(
            "id"          => $id,
            "customer_id" => $customer_id,
            "sale_uid"    => xss_clean($request->post("sale_uid")),
            "date"        => $this->tanggal($request->post("date")) ?: date("Y-m-d"),
            "fee_per_kg"  => $this->angka($request->post("fee_per_kg")),
            "status"      => "Processing",
        ));
        return redirect("transaksi/penjualan/detail/".$id);
    }

    public function hapus(Request $request)
    {
        $id = $request->post("id_hapus");
        $this->sales_model->update_data("sales", array("deleted_at" => date("Y-m-d H:i:s")), array("id" => $id));
        if($request->ajax()) {
            return json_encode(array("ok" => true));
        }
        return redirect("transaksi/penjualan");
    }

    /* ----------------------------- DETAIL ----------------------------- */
    public function detail($id)
    {
        $html = '';
        $s = $this->ambil($id);
        $data["s"]         = $s;
        $data["details"]   = $this->sales_model->get_details($id);
        $data["payments"]  = $this->sales_model->get_payments($id);
        $data["pengiriman_pembelian"] = $this->sales_model->get_pengiriman_pembelian_tersedia();
        $data["suppliers"] = DB::table("suppliers")->whereNull("deleted_at")->orderBy("supplier_name", "ASC")->get();
        $data["customers"] = DB::table("customers")->whereNull("deleted_at")->orderBy("customer_name", "ASC")->get();

        $html .= $this->header();
        $html .= view('admin.transaksi.penjualan-detail', $data);
        $html .= view('admin.template.footer');

        return $html;
    }

    /** Simpan data pengiriman + hasil timbangan pabrik */
    public function simpan_pabrik(Request $request)
    {
        $id = $request->post("sale_id");
        $s = $this->ambil($id);
        $this->cek_bisa_edit($s);

        $this->sales_model->update_data("sales", array(
            "customer_id"      => $request->post("customer_id") ?: $s->customer_id,
            "sale_uid"         => xss_clean($request->post("sale_uid")),
            "date"             => $this->tanggal($request->post("date")) ?: $s->date,
            "factory_weight"   => $this->angka($request->post("factory_weight")),
            "deduction_weight" => $this->angka($request->post("deduction_weight")),
            "factory_price"    => $this->angka($request->post("factory_price")),
            "fee_per_kg"       => $this->angka($request->post("fee_per_kg")),
            "note"             => xss_clean($request->post("note")),
        ), array("id" => $id));
        $this->sales_model->hitung_ulang($id);

        session()->flash("pesan", "Data pengiriman & hasil pabrik disimpan.");
        return redirect("transaksi/penjualan/detail/".$id);
    }

    /** Tambah muatan (baris pemasok) */
    public function tambah_muatan(Request $request)
    {
        $sale_id = $request->post("sale_id");
        $s = $this->ambil($sale_id);
        $this->cek_bisa_edit($s);

        $supplier_id = $request->post("supplier_id");
        $purchase_detail_id = $request->post("purchase_detail_id") ?: NULL;

        // Bila diambil dari pengiriman pembelian, pemasok mengikuti pembelian tsb
        if($purchase_detail_id) {
            $pd = DB::selectOne("SELECT purchases.supplier_id FROM purchase_details
                    JOIN purchases ON purchases.id = purchase_details.purchase_id
                    WHERE purchase_details.id = ?", [$purchase_detail_id]);
            if($pd) {
                $supplier_id = $pd->supplier_id;
            }
        }
        if(!$supplier_id) {
            session()->flash("pesan_error", "Pemasok wajib dipilih.");
            return redirect("transaksi/penjualan/detail/".$sale_id);
        }

        $qty   = $this->angka($request->post("qty"));
        $price = $this->angka($request->post("price"));
        $muat  = $this->angka($request->post("load_cost"));
        $eksp  = $this->angka($request->post("shipping_cost"));
        $lain  = $this->angka($request->post("other_cost"));
        $sub_total = round($qty * $price);

        $this->sales_model->simpan_data("sale_details", array(
            "id"                 => id_primary(),
            "sale_id"            => $sale_id,
            "supplier_id"        => $supplier_id,
            "purchase_detail_id" => $purchase_detail_id,
            "bags"               => (int)$this->angka($request->post("bags")),
            "qty"                => $qty,
            "price"              => $price,
            "sub_total"          => $sub_total,
            "load_cost"          => $muat,
            "shipping_cost"      => $eksp,
            "other_cost"         => $lain,
            "total_expense"      => $sub_total + $muat + $eksp + $lain,
            "note"               => xss_clean($request->post("note")),
        ));
        $this->sales_model->hitung_ulang($sale_id);

        session()->flash("pesan", "Muatan ditambahkan.");
        return redirect("transaksi/penjualan/detail/".$sale_id);
    }

    public function hapus_muatan($id)
    {
        $d = DB::table("sale_details")->where("id", $id)->first();
        if(!$d) {
            abort(404);
        }
        $s = $this->ambil($d->sale_id);
        $this->cek_bisa_edit($s);

        $this->sales_model->hapus_data("sale_details", array("id" => $id));
        $this->sales_model->hitung_ulang($d->sale_id);
        session()->flash("pesan", "Muatan dihapus.");
        return redirect("transaksi/penjualan/detail/".$d->sale_id);
    }

    /** Pembayaran dari pabrik */
    public function tambah_bayar(Request $request)
    {
        $sale_id = $request->post("sale_id");
        $s = $this->ambil($sale_id);

        $paid = $this->angka($request->post("paid"));
        if($paid <= 0) {
            session()->flash("pesan_error", "Nominal pembayaran harus lebih dari 0.");
            return redirect("transaksi/penjualan/detail/".$sale_id);
        }
        $type = $request->post("type") == "Pelunasan" ? "Pelunasan" : "DP";

        $this->sales_model->simpan_data("sale_payments", array(
            "id"      => id_primary(),
            "sale_id" => $sale_id,
            "date"    => $this->tanggal($request->post("date")) ?: date("Y-m-d"),
            "paid"    => $paid,
            "type"    => $type,
            "note"    => xss_clean($request->post("note")),
        ));
        $this->sales_model->hitung_ulang($sale_id);

        session()->flash("pesan", "Pembayaran pabrik dicatat.");
        return redirect("transaksi/penjualan/detail/".$sale_id);
    }

    public function hapus_bayar($id)
    {
        $p = DB::table("sale_payments")->where("id", $id)->first();
        if(!$p) {
            abort(404);
        }
        $this->sales_model->hapus_data("sale_payments", array("id" => $id));
        $this->sales_model->hitung_ulang($p->sale_id);
        session()->flash("pesan", "Pembayaran dihapus.");
        return redirect("transaksi/penjualan/detail/".$p->sale_id);
    }

    /** Tandai selesai / buka kembali */
    public function selesai($id)
    {
        $this->ambil($id);
        $this->sales_model->hitung_ulang($id);
        $this->sales_model->update_data("sales", array("status" => "Done"), array("id" => $id));
        session()->flash("pesan", "Penjualan ditandai Selesai.");
        return redirect("transaksi/penjualan/detail/".$id);
    }

    public function buka($id)
    {
        $this->ambil($id);
        $this->sales_model->update_data("sales", array("status" => "Processing"), array("id" => $id));
        session()->flash("pesan", "Penjualan dibuka kembali untuk diubah.");
        return redirect("transaksi/penjualan/detail/".$id);
    }

    /** Cetak satu pengiriman dengan format arang.pdf */
    public function cetak($id)
    {
        $html = '';
        $s = $this->ambil($id);
        $data["sales"] = $this->sales_model->laporan_penjualan($s->date ?: "1970-01-01", $s->date ?: "2999-12-31");
        $data["sales"] = array_values(array_filter($data["sales"], function($x) use ($id) { return $x->id == $id; }));
        $data["judul"] = "LAPORAN PENGIRIMAN PABRIK";
        $data["filter"] = array(
            "Pabrik"   => $s->customer_name,
            "No. Nota" => $s->sale_uid,
            "Tanggal"  => $s->date ? tgl_indo($s->date) : "-",
        );
        $data["excel"] = FALSE;
        $html .= view('admin.laporan.laporan-penjualan-pabrik-tampil', $data);

        return $html;
    }
}
