<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class SuppliersModel extends BaseModel
{
    protected $table = 'suppliers';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'supplier_name', null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->whereNull('suppliers.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'supplier_name', $cari);
            });
        }

        return $this->urutkan($query, ['supplier_name' => 'ASC']);
    }

    public function suppliers_all()
    {
        return DB::table('suppliers')->whereNull('deleted_at')->orderBy('supplier_name', 'ASC')->get();
    }
}
