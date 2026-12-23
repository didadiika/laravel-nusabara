<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class ProductsModel extends BaseModel
{
    protected $table = 'products';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'product_name', 'unit', null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->whereNull('products.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'product_name', $cari);
                $this->like($q, 'unit', $cari);
            });
        }

        return $this->urutkan($query, ['product_name' => 'ASC']);
    }

    public function pengirim_all()
    {
        return DB::table('pengirim')->whereNull('deleted_at')->orderBy('pengirim', 'ASC')->get();
    }
}
