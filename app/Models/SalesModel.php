<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * SalesModel
 * Penjualan = pengiriman arang ke pabrik (tabel sales, sale_details, sale_payments).
 * Semua angka turunan (total, netto, bruto, fee, laba, piutang) dihitung di hitung_ulang().
 */
class SalesModel extends BaseModel
{
    protected $table = 'sales';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'sales.date', 'sales.sale_uid', 'customers.customer_name', 'sales.total_kg',
        'sales.factory_weight', 'sales.net_payment', 'sales.profit', 'sales.payment_status', null];

    /* ------------------------------------------------------------------
     * DATATABLES (server side)
     * ----------------------------------------------------------------*/
    protected function semua_data(): Builder
    {
        return DB::table('sales')->whereNull('deleted_at');
    }

    /** Penjualan aktif + nama pabrik */
    private function sales_aktif(): Builder
    {
        return DB::table('sales')
            ->select('sales.*', 'customers.customer_name')
            ->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
            ->whereNull('sales.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->sales_aktif();

        $cari = trim((string) $this->kata_cari());
        if ($cari != '') {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'customers.customer_name', $cari);
                $this->like($q, 'sales.sale_uid', $cari);
                $this->like($q, 'sales.payment_status', $cari);
                if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $cari, $m)) {
                    $q->orWhere('sales.date', $m[3].'-'.$m[2].'-'.$m[1]);
                }
            });
        }

        $order = $this->param('order');
        $kolom = $this->order_kolom[$order[0]['column'] ?? ''] ?? null;
        if ($kolom !== null) {
            $query->orderBy($kolom, strtolower($order[0]['dir'] ?? '') == 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('sales.date', 'desc')->orderBy('sales.created_at', 'desc');
        }

        return $query;
    }

    /* ------------------------------------------------------------------
     * AMBIL DATA
     * ----------------------------------------------------------------*/
    public function get_sale($id)
    {
        return $this->sales_aktif()
            ->addSelect('customers.address as customer_address', 'customers.phone as customer_phone')
            ->where('sales.id', $id)
            ->first();
    }

    public function get_details($sale_id)
    {
        return DB::table('sale_details')
            ->select('sale_details.*', 'suppliers.supplier_name', 'purchases.purchase_uid')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'sale_details.supplier_id')
            ->leftJoin('purchase_details', 'purchase_details.id', '=', 'sale_details.purchase_detail_id')
            ->leftJoin('purchases', 'purchases.id', '=', 'purchase_details.purchase_id')
            ->where('sale_details.sale_id', $sale_id)
            ->orderBy('sale_details.created_at', 'asc')
            ->get();
    }

    public function get_payments($sale_id)
    {
        return DB::table('sale_payments')
            ->where('sale_id', $sale_id)
            ->orderBy('date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Pengiriman dari menu Pembelian (purchase_details) yang belum dipakai
     * di penjualan mana pun. Dipakai untuk mengisi otomatis form muatan.
     */
    public function get_pengiriman_pembelian_tersedia()
    {
        return DB::select("SELECT purchase_details.*, purchases.purchase_uid, purchases.supplier_id, suppliers.supplier_name
                FROM purchase_details
                JOIN purchases ON purchases.id = purchase_details.purchase_id AND purchases.deleted_at IS NULL
                JOIN suppliers ON suppliers.id = purchases.supplier_id
                LEFT JOIN sale_details ON sale_details.purchase_detail_id = purchase_details.id
                LEFT JOIN sales ON sales.id = sale_details.sale_id AND sales.deleted_at IS NULL
                WHERE sales.id IS NULL
                ORDER BY purchase_details.date_shiping DESC, purchase_details.created_at DESC");
    }

    /**
     * Hitung ulang semua angka turunan satu penjualan.
     * Rumus mengikuti arang.pdf:
     *   Jumlah            = Kg x Harga
     *   Total Pengeluaran = Jumlah + Biaya Muat + Ekspedisi + Lain-lain
     *   Netto             = Timbangan Pabrik - Potongan Kadar Air & Abu
     *   Bruto             = Netto x Harga Pabrik
     *   Fee Pabrik        = Timbangan Pabrik x Fee per kg
     *   Pembayaran Netto  = Bruto - Fee
     *   Rugi / Laba       = Pembayaran Netto - Total Pengeluaran
     */
    public function hitung_ulang($sale_id)
    {
        $s = DB::table("sales")->where("id", $sale_id)->first();
        if(!$s) {
            return;
        }

        $d = DB::selectOne("SELECT COALESCE(SUM(bags),0) bags, COALESCE(SUM(qty),0) kg,
                    COALESCE(SUM(sub_total),0) beli,
                    COALESCE(SUM(load_cost + shipping_cost + other_cost),0) biaya
                    FROM sale_details WHERE sale_id = ?", [$sale_id]);

        $p = DB::selectOne("SELECT COALESCE(SUM(paid),0) paid FROM sale_payments WHERE sale_id = ?", [$sale_id]);

        $total_expense = $d->beli + $d->biaya;
        $netto  = $s->factory_weight > 0 ? max(0, $s->factory_weight - $s->deduction_weight) : 0;
        $bruto  = round($netto * $s->factory_price);
        $fee    = round($s->factory_weight * $s->fee_per_kg);
        $tagihan = $bruto - $fee;
        $laba   = $tagihan - $total_expense;

        $status_bayar = ($tagihan > 0 && $p->paid >= $tagihan) ? "Lunas" : "Belum Lunas";

        DB::table("sales")->where("id", $sale_id)->update(array(
            "total_bags"     => $d->bags,
            "total_kg"       => $d->kg,
            "total_purchase" => $d->beli,
            "total_cost"     => $d->biaya,
            "total_expense"  => $total_expense,
            "netto_weight"   => $netto,
            "gross_payment"  => $bruto,
            "fee_total"      => $fee,
            "net_payment"    => $tagihan,
            "profit"         => $laba,
            "total_payments" => $p->paid,
            "payment_status" => $status_bayar,
        ));
    }

    /* ------------------------------------------------------------------
     * LAPORAN
     * ----------------------------------------------------------------*/

    /**
     * Data Laporan Penjualan (format arang.pdf).
     * Hasil: array penjualan, masing-masing berisi ->details dan ringkasan pembayaran.
     */
    public function laporan_penjualan($dari, $sampai, $customer_id = '*', $status_bayar = '*')
    {
        $query = $this->sales_aktif()
            ->where('sales.date', '>=', $dari)
            ->where('sales.date', '<=', $sampai);
        if ($customer_id != '*' && $customer_id != '') {
            $query->where('sales.customer_id', $customer_id);
        }
        if ($status_bayar != '*' && $status_bayar != '') {
            $query->where('sales.payment_status', $status_bayar);
        }
        $sales = $query->orderBy('sales.date', 'asc')->orderBy('sales.created_at', 'asc')->get()->all();

        foreach ($sales as $s) {
            $s->details = $this->get_details($s->id)->all();
            $pay = DB::selectOne("SELECT
                    COALESCE(SUM(CASE WHEN type='DP' THEN paid ELSE 0 END),0) dp,
                    COALESCE(SUM(CASE WHEN type<>'DP' THEN paid ELSE 0 END),0) lunas,
                    MAX(date) tgl_bayar
                    FROM sale_payments WHERE sale_id = ?", [$s->id]);
            $s->dp = $pay->dp;
            $s->lunas = $pay->lunas;
            $s->tgl_bayar = $pay->tgl_bayar;
        }

        return $sales;
    }

    /** Piutang pabrik: tagihan yang sudah ditimbang tetapi belum lunas */
    public function laporan_piutang($customer_id = '*', $per_tanggal = null)
    {
        $query = $this->sales_aktif()
            ->where('sales.factory_weight', '>', 0)
            ->whereColumn('sales.net_payment', '>', 'sales.total_payments');
        if ($customer_id != '*' && $customer_id != '') {
            $query->where('sales.customer_id', $customer_id);
        }
        if ($per_tanggal) {
            $query->where('sales.date', '<=', $per_tanggal);
        }

        return $query->orderBy('customers.customer_name', 'asc')->orderBy('sales.date', 'asc')->get();
    }

    /** Pengiriman yang belum ditimbang pabrik (tagihan belum bisa dihitung) */
    public function belum_ditimbang($customer_id = '*')
    {
        $query = $this->sales_aktif()->where('sales.factory_weight', 0);
        if ($customer_id != '*' && $customer_id != '') {
            $query->where('sales.customer_id', $customer_id);
        }

        return $query->orderBy('sales.date', 'asc')->get();
    }
}
