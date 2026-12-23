<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class PembelianModel extends BaseModel
{
    protected $table = 'purchases';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'purchases.date', 'purchases.purchase_uid', 'suppliers.supplier_name', 'purchases.total', 'purchases.status', null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->select('purchases.*', 'suppliers.supplier_name')
            ->join('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
            ->whereNull('purchases.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'purchases.purchase_uid', $cari);
                $this->like($q, 'suppliers.supplier_name', $cari);
                $this->like($q, 'purchases.total', $cari);
                $this->like($q, 'purchases.status', $cari);
            });
        }

        return $this->urutkan($query, ['purchases.created_at' => 'DESC']);
    }

    public function tampil_data_edit($id)
    {
        return DB::table('pembelian')->where('pembelian.id_pembelian', $id)->get();
    }

    public function tampil_keranjang($id)
    {
        return DB::table('pembelian_d')->where('id_pembelian', $id)->get();
    }

    public function cari_total($id)
    {
        return DB::select("select sum(sub_total) as total from pembelian_d where id_pembelian=? ", [$id]);
    }
}
