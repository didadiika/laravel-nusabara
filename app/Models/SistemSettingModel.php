<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class SistemSettingModel extends BaseModel
{
    protected $table = 'app_settings';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'maintenance', null];

    protected string $sumber = 'post';

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'maintenance', $cari);
            });
        }

        return $this->urutkan($query, ['id' => 'ASC']);
    }

    public function tampil_data_edit($id)
    {
        return DB::table('app_settings')->where('id', $id)->get();
    }
}
