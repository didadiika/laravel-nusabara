<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel yang sudah ada beserta isinya tidak disentuh
        if (Schema::hasTable('backup_db')) {
            return;
        }

        Schema::create('backup_db', function (Blueprint $t) {
            $t->engine('InnoDB');
            $t->charset('latin1');
            $t->collation('latin1_swedish_ci');

            $t->char('id_backup', 36);
            $t->dateTime('date_time', 0);
            $t->text('folder')->nullable();
            $t->text('nama_file')->nullable();
            $t->text('link_file');
            $t->text('uploaded_to')->nullable();
            $t->timestamp('updated_at', 0)->useCurrent()->useCurrentOnUpdate();

            $t->primary('id_backup');
        });
    }

    public function down(): void
    {
        // Sengaja kosong supaya rollback tidak pernah menghapus data
    }
};
