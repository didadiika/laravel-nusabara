<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class LoginModel extends BaseModel
{
    protected $table = 'users';

    protected $primaryKey = 'id';

    public function cek_login($tabel, $username)
    {
        return DB::table($tabel)->where('username', $username)->first();
    }

    public function periksa_hosting()
    {
        return DB::select("select * from account");
    }
}
