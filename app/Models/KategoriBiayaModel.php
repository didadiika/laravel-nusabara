<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class KategoriBiayaModel extends BaseModel
{
    protected $table = 'cost_types';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'cost_name', null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->whereNull('cost_types.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'cost_name', $cari);
            });
        }

        return $this->urutkan($query, ['cost_name' => 'ASC']);
    }

    public function suppliers_all()
    {
        return DB::table('cost_types')->whereNull('deleted_at')->orderBy('cost_name', 'ASC')->get();
    }
}
