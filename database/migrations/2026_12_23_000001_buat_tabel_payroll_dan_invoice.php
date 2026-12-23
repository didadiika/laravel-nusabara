<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel yang dibutuhkan modul Payroll dan Invoice.
 * Hanya membuat tabel yang BELUM ada; tabel yang sudah ada beserta isinya tidak disentuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->buat('gaji', function (Blueprint $t) {
            $t->char('id_gaji', 36)->primary();
            $t->string('nama_gaji', 100);
        });
        $this->buat('jabatan', function (Blueprint $t) {
            $t->char('id_jabatan', 36)->primary();
            $t->string('jabatan', 100);
            $t->char('id_gaji', 36)->nullable()->comment('Jenis gaji yang nominalnya terisi otomatis');
            $t->decimal('nominal', 15, 2)->default(0)->comment('Gaji harian');
        });
        $this->buat('pegawai', function (Blueprint $t) {
            $t->char('id_pegawai', 36)->primary();
            $t->string('nama_pegawai', 150);
            $t->text('alamat')->nullable();
            $t->char('id_jabatan', 36)->nullable()->index();
            $this->waktu($t);
        });
        $this->buat('gaji_slip', function (Blueprint $t) {
            $t->char('id_gaji_slip', 36)->primary();
            $t->char('id_pegawai', 36)->index();
            $t->string('no_slip', 10)->nullable()->comment('yymmdd + 4 angka urut');
            $t->date('tanggal')->nullable();
            $t->integer('tahun');
            $t->integer('bulan');
            $t->integer('minggu_ke');
            $t->text('keterangan')->nullable();
            $t->decimal('total', 15, 2)->default(0);
            $t->string('status', 20)->default('Proses')->comment('Proses / Simpan / Selesai');
            $this->waktu($t);
        });
        $this->buat('detail_gaji_slip', function (Blueprint $t) {
            $t->char('id_dgs', 36)->primary();
            $t->char('id_gaji_slip', 36)->index();
            $t->char('id_gaji', 36);
            $t->decimal('gaji_satuan', 15, 2)->default(0);
            $t->integer('qty')->default(1);
            $t->decimal('sub_total', 15, 2)->default(0);
            $t->dateTime('created_at')->useCurrent();
        });

        $this->buat('pelanggan', function (Blueprint $t) {
            $t->char('id_pelanggan', 36)->primary();
            $t->string('nama_pelanggan', 150);
            $t->text('alamat')->nullable();
            $t->string('telepon', 50)->nullable();
            $this->waktu($t);
        });
        $this->buat('invoice', function (Blueprint $t) {
            $t->char('id_invoice', 36)->primary();
            $t->char('id_pelanggan', 36)->index();
            $t->string('no_polisi', 20)->nullable();
            $t->date('tanggal')->nullable();
            $t->decimal('total_tonase', 15, 2)->default(0);
            $t->decimal('harga_kbk', 15, 2)->default(0);
            $t->decimal('total', 15, 2)->default(0);
            $t->string('status', 20)->default('Proses');
            $t->string('status_bayar', 20)->default('Belum Lunas');
            $this->waktu($t);
        });
        $this->buat('invoice_d', function (Blueprint $t) {
            $t->char('id_id', 36)->primary();
            $t->char('id_invoice', 36)->index();
            $t->string('nama_barang', 150)->nullable();
            $t->decimal('qty', 15, 2)->default(0);
            $t->decimal('harga', 15, 2)->default(0);
            $t->decimal('sub_total', 15, 2)->default(0);
            $t->dateTime('created_at')->useCurrent();
        });
        $this->buat('invoice_bayar', function (Blueprint $t) {
            $t->char('id_ib', 36)->primary();
            $t->char('id_invoice', 36)->index();
            $t->date('tanggal')->nullable();
            $t->decimal('bayar', 15, 2)->default(0);
            $this->waktu($t);
        });
        $this->buat('transaksi_invoice', function (Blueprint $t) {
            $t->char('id_ti', 36)->primary();
            $t->char('id_invoice', 36)->index();
            $t->char('id_transaksi', 36);
        });
    }

    public function down(): void
    {
        // Sengaja kosong: tabel bisa jadi sudah ada sebelum migrasi ini, jadi tidak dihapus otomatis.
    }

    private function buat(string $tabel, Closure $kolom): void
    {
        if (! Schema::hasTable($tabel)) {
            Schema::create($tabel, $kolom);
        }
    }

    private function waktu(Blueprint $t): void
    {
        $t->dateTime('created_at')->useCurrent();
        $t->dateTime('updated_at')->nullable();
        $t->dateTime('deleted_at')->nullable();
    }
};
