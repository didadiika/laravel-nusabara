<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class SettingBackupModel extends BaseModel
{
    protected $table = 'backup_setting';

    protected $primaryKey = 'id';

    protected array $order_kolom = [null, 'switch', 'day_backup', null];

    protected string $sumber = 'post';

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'switch', $cari);
                $this->like($q, 'day_backup', $cari);
            });
        }

        return $this->urutkan($query, ['id' => 'ASC']);
    }

    public function tampil_data_edit($id)
    {
        return DB::table('backup_setting')->where('backup_setting', $id)->get();
    }
}
