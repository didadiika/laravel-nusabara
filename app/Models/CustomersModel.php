<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class CustomersModel extends BaseModel
{
    protected $table = 'customers';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'customer_name', 'address', 'phone', null];

    protected function semua_data(): Builder
    {
        return DB::table($this->table)
            ->whereNull('customers.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'customer_name', $cari);
                $this->like($q, 'address', $cari);
                $this->like($q, 'phone', $cari);
            });
        }

        return $this->urutkan($query, ['customer_name' => 'ASC']);
    }

    public function pelanggan_all()
    {
        return DB::table('customers')->whereNull('deleted_at')->orderBy('customer_name', 'ASC')->get();
    }
}
