<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class TransaksiModel extends BaseModel
{
    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    protected array $order_kolom = [null, 'tanggal', 'keterangan', 'debit', 'kredit', 'jenis', null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->whereNull('transaksi.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'keterangan', $cari);
                $this->like($q, 'tanggal', substr($cari, 6, 4)."-".substr($cari, 3, 2)."-".substr($cari, 0, 2));
                $this->like($q, 'debit', $cari);
                $this->like($q, 'kredit', $cari);
                $this->like($q, 'jenis', $cari);
            });
        }

        return $this->urutkan($query, ['tanggal' => 'DESC', 'created_at' => 'DESC']);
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
