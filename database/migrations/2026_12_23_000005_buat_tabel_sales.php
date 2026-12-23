<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel yang sudah ada beserta isinya tidak disentuh
        if (Schema::hasTable('sales')) {
            return;
        }

        Schema::create('sales', function (Blueprint $t) {
            $t->engine('InnoDB');
            $t->charset('latin1');
            $t->collation('latin1_swedish_ci');

            $t->char('id', 36);
            $t->char('customer_id', 36)->comment('Pabrik (tabel customers)');
            $t->string('sale_uid', 100)->nullable()->comment('No. Nota / Surat Jalan');
            $t->date('date')->nullable()->comment('Tgl Pengiriman Pabrik');
            $t->decimal('factory_weight', 15, 2)->default('0.00')->comment('Timbangan Pabrik (kg)');
            $t->decimal('deduction_weight', 15, 2)->default('0.00')->comment('Potongan Kadar Air dan Abu (kg)');
            $t->decimal('factory_price', 15, 2)->default('0.00')->comment('Harga Pabrik per kg');
            $t->decimal('fee_per_kg', 15, 2)->default('0.00')->comment('Fee Pabrik per kg (x timbangan pabrik)');
            $t->integer('total_bags')->default('0')->comment('Jumlah karung');
            $t->decimal('total_kg', 15, 2)->default('0.00')->comment('Total kg dikirim');
            $t->decimal('total_purchase', 15, 2)->default('0.00')->comment('Total Kg x Harga beli');
            $t->decimal('total_cost', 15, 2)->default('0.00')->comment('Biaya muat + ekspedisi + lain-lain');
            $t->decimal('total_expense', 15, 2)->default('0.00')->comment('Total Pengeluaran');
            $t->decimal('netto_weight', 15, 2)->default('0.00')->comment('Hasil Timbangan Pabrik Netto');
            $t->decimal('gross_payment', 15, 2)->default('0.00')->comment('Pembayaran Pabrik Bruto');
            $t->decimal('fee_total', 15, 2)->default('0.00')->comment('Fee Pabrik (rupiah)');
            $t->decimal('net_payment', 15, 2)->default('0.00')->comment('Pembayaran Pabrik Netto (tagihan)');
            $t->decimal('profit', 15, 2)->default('0.00')->comment('Rugi / Laba');
            $t->decimal('total_payments', 15, 2)->default('0.00')->comment('Total sudah dibayar pabrik');
            $t->string('payment_status', 20)->default('Belum Lunas');
            $t->string('status', 20)->default('Processing')->comment('Processing / Done');
            $t->text('note')->nullable();
            $t->dateTime('created_at', 0)->useCurrent();
            $t->dateTime('updated_at', 0)->nullable()->useCurrentOnUpdate();
            $t->dateTime('deleted_at', 0)->nullable();

            $t->primary('id');
            $t->index('customer_id', 'customer_id');
            $t->index('date', 'date');
        });
    }

    public function down(): void
    {
        // Sengaja kosong supaya rollback tidak pernah menghapus data
    }
};
