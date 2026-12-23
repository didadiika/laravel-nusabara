<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel yang sudah ada beserta isinya tidak disentuh
        if (Schema::hasTable('backup_setting')) {
            return;
        }

        Schema::create('backup_setting', function (Blueprint $t) {
            $t->engine('InnoDB');
            $t->charset('latin1');
            $t->collation('latin1_swedish_ci');

            $t->integer('id')->autoIncrement();
            $t->enum('switch', ['On', 'Off'])->default('Off');
            $t->integer('day_backup')->nullable();
        });

        // Backup otomatis bawaan: mati, simpan 1 hari
        DB::table('backup_setting')->insert(['switch' => 'Off', 'day_backup' => 1]);
    }

    public function down(): void
    {
        // Sengaja kosong supaya rollback tidak pernah menghapus data
    }
};
