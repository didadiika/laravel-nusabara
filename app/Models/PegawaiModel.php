<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class PegawaiModel extends BaseModel
{
    protected $table = 'pegawai';

    protected $primaryKey = 'id_pegawai';

    public function tampil_pegawai()
    {
        return DB::table('pegawai')->whereNull('deleted_at')->orderBy('nama_pegawai')->get();
    }

    public function tampil_data_edit($id)
    {
        return DB::table('pegawai')
            ->select('pegawai.*', 'jabatan.jabatan', 'jabatan.nominal')
            ->leftJoin('jabatan', 'jabatan.id_jabatan', '=', 'pegawai.id_jabatan')
            ->where('pegawai.id_pegawai', $id)
            ->get();
    }
}
