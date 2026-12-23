<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class BankModel extends BaseModel
{
    protected $table = 'rekening_bank';

    protected $primaryKey = 'id_bank';

    public function tampil_data()
    {
        return DB::table('rekening_bank')->get();
    }

    public function tampil_data_edit($id_user)
    {
        return DB::table('user')->where('id_user', $id_user)->get();
    }
}
