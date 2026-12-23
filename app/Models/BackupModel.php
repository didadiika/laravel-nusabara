<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class BackupModel extends BaseModel
{
    protected $table = 'backup_db';

    protected $primaryKey = 'id_backup';

    public function tampil_data($tgl)
    {
        return DB::table('backup_db')->whereRaw('DATE(date_time) = ?', [$tgl])->get();
    }

    public function tampil_data_agregat($a)
    {
        return DB::table('backup_db')->where('date_time', '<', $a)->get();
    }

    public function tampil_data_hari($date)
    {
        return DB::table('backup_db')->whereRaw('DATE(date_time) = ?', [$date])->orderBy('date_time', 'ASC')->get();
    }
}
