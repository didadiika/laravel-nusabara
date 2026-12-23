<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel yang sudah ada beserta isinya tidak disentuh
        if (Schema::hasTable('sale_details')) {
            return;
        }

        Schema::create('sale_details', function (Blueprint $t) {
            $t->engine('InnoDB');
            $t->charset('latin1');
            $t->collation('latin1_swedish_ci');

            $t->char('id', 36);
            $t->char('sale_id', 36);
            $t->char('supplier_id', 36)->comment('Pemasok (tabel suppliers)');
            $t->char('purchase_detail_id', 36)->nullable()->comment('Opsional: diambil dari pengiriman di menu Pembelian');
            $t->integer('bags')->default('0');
            $t->decimal('qty', 15, 2)->default('0.00')->comment('Kg');
            $t->decimal('price', 15, 2)->default('0.00')->comment('Harga beli per kg');
            $t->decimal('sub_total', 15, 2)->default('0.00')->comment('Jumlah = qty x price');
            $t->decimal('load_cost', 15, 2)->default('0.00')->comment('Biaya Muat');
            $t->decimal('shipping_cost', 15, 2)->default('0.00')->comment('Ekspedisi');
            $t->decimal('other_cost', 15, 2)->default('0.00')->comment('Lain-lain');
            $t->decimal('total_expense', 15, 2)->default('0.00')->comment('sub_total + semua biaya');
            $t->text('note')->nullable();
            $t->dateTime('created_at', 6)->useCurrent()->comment('mikrodetik agar urutan input terjaga');
            $t->dateTime('updated_at', 0)->nullable()->useCurrentOnUpdate();

            $t->primary('id');
            $t->index('sale_id', 'sale_id');
            $t->index('supplier_id', 'supplier_id');
            $t->index('purchase_detail_id', 'purchase_detail_id');
        });
    }

    public function down(): void
    {
        // Sengaja kosong supaya rollback tidak pernah menghapus data
    }
};
