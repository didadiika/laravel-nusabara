<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel yang sudah ada beserta isinya tidak disentuh
        if (Schema::hasTable('sale_payments')) {
            return;
        }

        Schema::create('sale_payments', function (Blueprint $t) {
            $t->engine('InnoDB');
            $t->charset('latin1');
            $t->collation('latin1_swedish_ci');

            $t->char('id', 36);
            $t->char('sale_id', 36);
            $t->date('date')->nullable();
            $t->decimal('paid', 15, 2)->default('0.00');
            $t->string('type', 20)->default('DP')->comment('DP / Pelunasan');
            $t->text('note')->nullable();
            $t->dateTime('created_at', 0)->useCurrent();
            $t->dateTime('updated_at', 0)->nullable()->useCurrentOnUpdate();

            $t->primary('id');
            $t->index('sale_id', 'sale_id');
        });
    }

    public function down(): void
    {
        // Sengaja kosong supaya rollback tidak pernah menghapus data
    }
};
