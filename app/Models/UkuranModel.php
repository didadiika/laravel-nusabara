<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class UkuranModel extends BaseModel
{
    protected $table = 'ukuran';

    protected $primaryKey = 'id_ukuran';

    protected array $order_kolom = [null, 'ukuran', null];

    protected string $sumber = 'post';

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->whereNull('ukuran.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'ukuran', $cari);
            });
        }

        return $this->urutkan($query, ['ukuran' => 'ASC']);
    }

    public function tampil_data_edit($id)
    {
        return DB::table('ukuran')->where('id_ukuran', $id)->get();
    }

    public function ukuran_all()
    {
        return DB::table('ukuran')->whereNull('deleted_at')->orderBy('ukuran', 'ASC')->get();
    }
}
