<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class RekeningModel extends BaseModel
{
    protected $table = 'rekening';

    protected $primaryKey = 'id_rekening';

    protected array $order_kolom = [null, 'rekening_bank.nama_bank', 'rekening.nama_rek', 'rekening.no_rek', null, null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->join('rekening_bank', 'rekening_bank.id_bank', '=', 'rekening.id_bank');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'rekening_bank.nama_bank', $cari);
                $this->like($q, 'rekening.nama_rek', $cari);
                $this->like($q, 'rekening.no_rek', $cari);
            });
        }

        return $this->urutkan($query, ['rekening_bank.nama_bank' => 'ASC']);
    }

    public function rekening_search($field, $data)
    {
        return DB::table('rekening')->where($field, $data)->get();
    }
}
