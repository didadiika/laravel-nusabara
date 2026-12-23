<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class AkunModel extends BaseModel
{
    protected $table = 'users';

    protected $primaryKey = 'id';

    public function tampil_data()
    {
        return DB::table('users')->where('level', '!=', 'Programmer')->get();
    }

    public function tampil_data_edit($id_user)
    {
        return DB::table('users')->where('id', $id_user)->get();
    }
}
