<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class HostingModel extends BaseModel
{
    protected $table = 'hosting';

    protected $primaryKey = 'id_hosting';

    protected array $order_kolom = [null, 'provider', 'email', 'masa_berlaku', null];

    protected string $sumber = 'post';

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'provider', $cari);
                $this->like($q, 'email', $cari);
                $this->like($q, 'masa_berlaku', substr($cari, 6, 4)."-".substr($cari, 3, 2)."-".substr($cari, 0, 2));
            });
        }

        return $this->urutkan($query, ['id_hosting' => 'ASC']);
    }

    public function tampil_data_edit($id)
    {
        return DB::table('hosting')->where('id_hosting', $id)->get();
    }
}
