<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BukukeuanganController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\SettingController;
use App\Http\Middleware\CekLogin;
use App\Http\Middleware\CekMasaBerlaku;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Semua alamat (URL) sama dengan aplikasi CodeIgniter 3:
|  - alamat dari application/config/routes.php, dan
|  - alamat otomatis CodeIgniter "controller/method".
| Route::post dipakai untuk semua aksi yang mengubah data, supaya terlindung token CSRF.
|--------------------------------------------------------------------------
*/

// {segmen?}: CodeIgniter mengabaikan tambahan alamat di belakang nama method (mis. pembelian/hapus/123)
// Karakter yang boleh ada di URL = permitted_uri_chars pada config.php CodeIgniter
Route::pattern('id', '[a-zA-Z 0-9~%.:_()@&\-!+=]+');
Route::pattern('segmen', '[a-zA-Z 0-9~%.:_()@&\-!+=\/]+');

Route::any('maintenance', [MaintenanceController::class, 'index']);

Route::middleware(CekMasaBerlaku::class)->group(function () {

    /* Login */
    Route::controller(LoginController::class)->group(function () {
        Route::any('/', 'index');
        Route::any('login-super', 'login_super');
        Route::any('login', 'index');
        Route::any('login/index/{segmen?}', 'index');
        Route::any('login/login_super/{segmen?}', 'login_super');
        Route::post('login/aksi_login/{segmen?}', 'aksi_login');
    });

    /* Backup otomatis database */
    Route::controller(BackupController::class)->group(function () {
        Route::post('backup', 'index');
        Route::post('backup/index/{segmen?}', 'index');
    });

    /* Wajib login */
    Route::middleware(CekLogin::class)->group(function () {

        /* Beranda */
        Route::controller(HomeController::class)->group(function () {
            Route::any('home', 'index');
            Route::any('home/index/{segmen?}', 'index');
        });

        /* Data master */
        Route::controller(DataController::class)->group(function () {
            Route::any('data/pelanggan/{segmen?}', 'pelanggan');
            Route::any('data/supplier/{segmen?}', 'supplier');
            Route::any('data/kategori-biaya', 'kategori_biaya');
            Route::any('data', 'index');
            Route::any('data/index/{segmen?}', 'index');
            Route::any('data/supplier_tampil/{segmen?}', 'supplier_tampil');
            Route::post('data/supplier_simpan/{segmen?}', 'supplier_simpan');
            Route::post('data/supplier_update/{segmen?}', 'supplier_update');
            Route::post('data/supplier_hapus/{segmen?}', 'supplier_hapus');
            Route::any('data/pelanggan_tampil/{segmen?}', 'pelanggan_tampil');
            Route::post('data/pelanggan_simpan/{segmen?}', 'pelanggan_simpan');
            Route::post('data/pelanggan_update/{segmen?}', 'pelanggan_update');
            Route::post('data/pelanggan_hapus/{segmen?}', 'pelanggan_hapus');
            Route::any('data/barang/{segmen?}', 'barang');
            Route::any('data/barang_tampil/{segmen?}', 'barang_tampil');
            Route::post('data/barang_simpan/{segmen?}', 'barang_simpan');
            Route::post('data/barang_update/{segmen?}', 'barang_update');
            Route::post('data/barang_hapus/{segmen?}', 'barang_hapus');
            Route::any('data/barang_cetak_absensi/{segmen?}', 'barang_cetak_absensi');
            Route::any('data/kategori_biaya/{segmen?}', 'kategori_biaya');
            Route::any('data/kategori_biaya_tampil/{segmen?}', 'kategori_biaya_tampil');
            Route::post('data/kategori_biaya_simpan/{segmen?}', 'kategori_biaya_simpan');
            Route::post('data/kategori_biaya_update/{segmen?}', 'kategori_biaya_update');
            Route::post('data/kategori_biaya_hapus/{segmen?}', 'kategori_biaya_hapus');
            Route::any('data/barang_cari/{segmen?}', 'barang_cari');
        });

        /* Transaksi pembelian */
        Route::controller(PembelianController::class)->group(function () {
            Route::any('transaksi/pembelian', 'index');
            Route::any('transaksi/pembelian/tambah-transaksi/{id}', 'tambah_transaksi');
            Route::any('transaksi/pembelian/cetak-nota/{id}', 'cetak_nota');
            Route::any('transaksi/pembelian/riwayat-pembayaran/{id}', 'riwayat_pembayaran');
            Route::post('transaksi/pembelian/hapus-bayar/{id}', 'hapus_bayar');
            Route::post('transaksi/pembelian/hapus-item/{id}', 'hapus_item');
            Route::post('transaksi/pembelian/hapus-cost/{id}', 'hapus_cost');
            Route::any('transaksi/pembelian/tambah-timbangan/{id}', 'tambah_transaksi');
            Route::any('pembelian', 'index');
            Route::any('pembelian/index/{segmen?}', 'index');
            Route::any('pembelian/tampil/{segmen?}', 'tampil');
            Route::any('pembelian/tambah_transaksi/{id}/{segmen?}', 'tambah_transaksi');
            Route::post('pembelian/buat/{segmen?}', 'buat');
            Route::post('pembelian/tambah_bayar/{segmen?}', 'tambah_bayar');
            Route::post('pembelian/hapus_bayar/{id}/{segmen?}', 'hapus_bayar');
            Route::post('pembelian/tambah_item/{segmen?}', 'tambah_item');
            Route::post('pembelian/hapus_item/{id}/{segmen?}', 'hapus_item');
            Route::post('pembelian/tambah_cost/{segmen?}', 'tambah_cost');
            Route::post('pembelian/hapus_cost/{id}/{segmen?}', 'hapus_cost');
            Route::any('pembelian/cetak_nota/{id}/{segmen?}', 'cetak_nota');
            Route::any('pembelian/pengirim_cari/{segmen?}', 'pengirim_cari');
            Route::post('pembelian/hapus/{segmen?}', 'hapus');
            Route::post('pembelian/update/{segmen?}', 'update');
            Route::post('pembelian/selesai/{segmen?}', 'selesai');
            Route::post('pembelian/buka/{id}/{segmen?}', 'buka');
            Route::post('pembelian/simpan/{segmen?}', 'simpan');
            Route::post('pembelian/tambah/{segmen?}', 'tambah');
            Route::post('pembelian/list_hapus/{segmen?}', 'list_hapus');
            Route::any('pembelian/cetak/{segmen?}', 'cetak');
            Route::post('pembelian/simpan_pembayaran/{segmen?}', 'simpan_pembayaran');
            Route::any('pembelian/riwayat_pembayaran/{id}/{segmen?}', 'riwayat_pembayaran');
        });

        /* Transaksi penjualan (pengiriman ke pabrik) */
        Route::controller(PenjualanController::class)->group(function () {
            Route::any('transaksi/penjualan', 'index');
            Route::any('transaksi/penjualan/detail/{id}', 'detail');
            Route::any('transaksi/penjualan/cetak/{id}', 'cetak');
            Route::post('transaksi/penjualan/hapus-muatan/{id}', 'hapus_muatan');
            Route::post('transaksi/penjualan/hapus-bayar/{id}', 'hapus_bayar');
            Route::post('transaksi/penjualan/selesai/{id}', 'selesai');
            Route::post('transaksi/penjualan/buka/{id}', 'buka');
            Route::any('transaksi/invoice', 'index');
            Route::any('penjualan', 'index');
            Route::any('penjualan/index/{segmen?}', 'index');
            Route::any('penjualan/tampil/{segmen?}', 'tampil');
            Route::post('penjualan/buat/{segmen?}', 'buat');
            Route::post('penjualan/hapus/{segmen?}', 'hapus');
            Route::any('penjualan/detail/{id}/{segmen?}', 'detail');
            Route::post('penjualan/simpan_pabrik/{segmen?}', 'simpan_pabrik');
            Route::post('penjualan/tambah_muatan/{segmen?}', 'tambah_muatan');
            Route::post('penjualan/hapus_muatan/{id}/{segmen?}', 'hapus_muatan');
            Route::post('penjualan/tambah_bayar/{segmen?}', 'tambah_bayar');
            Route::post('penjualan/hapus_bayar/{id}/{segmen?}', 'hapus_bayar');
            Route::post('penjualan/selesai/{id}/{segmen?}', 'selesai');
            Route::post('penjualan/buka/{id}/{segmen?}', 'buka');
            Route::any('penjualan/cetak/{id}/{segmen?}', 'cetak');
        });

        /* Invoice (modul lama) */
        Route::controller(InvoiceController::class)->group(function () {
            Route::any('transaksi/invoice/tambah-barang/{id}', 'tambah_barang');
            Route::any('transaksi/invoice/tambah-pengeluaran/{id}', 'tambah_pengeluaran');
            Route::any('transaksi/invoice/cetak-nota/{id}', 'cetak_nota');
            Route::any('transaksi/invoice/surat-jalan/{id}', 'surat_jalan');
            Route::any('transaksi/invoice/riwayat-pembayaran/{id}', 'riwayat_pembayaran');
            Route::any('invoice', 'index');
            Route::any('invoice/index/{segmen?}', 'index');
            Route::any('invoice/tambah_barang/{id}/{segmen?}', 'tambah_barang');
            Route::any('invoice/cetak_nota/{id}/{segmen?}', 'cetak_nota');
            Route::any('invoice/surat_jalan/{id}/{segmen?}', 'surat_jalan');
            Route::any('invoice/pelanggan_cari/{segmen?}', 'pelanggan_cari');
            Route::any('invoice/supplier_cari/{segmen?}', 'supplier_cari');
            Route::any('invoice/barang_cari/{segmen?}', 'barang_cari');
            Route::post('invoice/selesai/{segmen?}', 'selesai');
            Route::any('invoice/tambah_pengeluaran/{id}/{segmen?}', 'tambah_pengeluaran');
            Route::post('invoice/simpan_pembayaran/{segmen?}', 'simpan_pembayaran');
            Route::post('invoice/hapus_pembayaran/{segmen?}', 'hapus_pembayaran');
            Route::any('invoice/riwayat_pembayaran/{id}/{segmen?}', 'riwayat_pembayaran');
        });

        /* Gaji karyawan */
        Route::controller(GajiController::class)->group(function () {
            Route::any('transaksi/gaji-karyawan', 'index');
            Route::any('transaksi/gaji-karyawan/tambah-gaji/{id}', 'tambah_gaji');
            Route::any('transaksi/gaji-karyawan/cetak/{id}', 'cetak');
            Route::any('gaji', 'index');
            Route::any('gaji/index/{segmen?}', 'index');
            Route::any('gaji/tampil/{segmen?}', 'tampil');
            Route::any('gaji/tambah_gaji/{id}/{segmen?}', 'tambah_gaji');
            Route::post('gaji/buat/{segmen?}', 'buat');
            Route::any('gaji/cetak_nota/{id}/{segmen?}', 'cetak_nota');
            Route::any('gaji/surat_jalan/{id}/{segmen?}', 'surat_jalan');
            Route::any('gaji/pelanggan_cari/{segmen?}', 'pelanggan_cari');
            Route::post('gaji/hapus/{segmen?}', 'hapus');
            Route::post('gaji/hapus_barang/{segmen?}', 'hapus_barang');
            Route::post('gaji/update/{segmen?}', 'update');
            Route::post('gaji/simpan/{segmen?}', 'simpan');
            Route::post('gaji/selesai/{segmen?}', 'selesai');
            Route::post('gaji/tambah/{segmen?}', 'tambah');
            Route::post('gaji/list_hapus/{segmen?}', 'list_hapus');
            Route::any('gaji/cetak/{id}/{segmen?}', 'cetak');
            Route::post('gaji/simpan_pembayaran/{segmen?}', 'simpan_pembayaran');
            Route::post('gaji/hapus_pembayaran/{segmen?}', 'hapus_pembayaran');
            Route::any('gaji/riwayat_pembayaran/{id}/{segmen?}', 'riwayat_pembayaran');
        });

        /* Payroll */
        Route::controller(PayrollController::class)->group(function () {
            Route::any('bayar-gaji', 'bayar');
            Route::any('bayar-gaji/input/{segmen?}', 'bayar_input');
            Route::any('bayar-gaji/cetak/{segmen}', 'bayar_cetak');
            Route::any('bayar-gaji/struk/{segmen}', 'bayar_struk');
            Route::any('payroll', 'index');
            Route::any('payroll/index/{segmen?}', 'index');
            Route::any('payroll/bayar/{segmen?}', 'bayar');
            Route::any('payroll/slip_tampil/{segmen?}', 'slip_tampil');
            Route::any('payroll/pegawai_detail_tampil/{segmen?}', 'pegawai_detail_tampil');
            Route::any('payroll/pegawai_cek_slip_ganda/{segmen?}', 'pegawai_cek_slip_ganda');
            Route::any('payroll/bayar_input/{segmen?}', 'bayar_input');
            Route::post('payroll/bayar_buat/{segmen?}', 'bayar_buat');
            Route::post('payroll/bayar_hapus/{segmen?}', 'bayar_hapus');
            Route::post('payroll/bayar_simpan/{segmen?}', 'bayar_simpan');
            Route::any('payroll/tampil_gaji_harian_pegawai/{segmen?}', 'tampil_gaji_harian_pegawai');
            Route::post('payroll/bayar_tambah/{segmen?}', 'bayar_tambah');
            Route::post('payroll/bayar_list_hapus/{segmen?}', 'bayar_list_hapus');
            Route::post('payroll/bayar_selesai/{segmen?}', 'bayar_selesai');
            Route::any('payroll/bayar_cetak/{segmen?}', 'bayar_cetak');
            Route::any('payroll/bayar_struk/{segmen?}', 'bayar_struk');
        });

        /* Buku keuangan */
        Route::controller(BukukeuanganController::class)->group(function () {
            Route::any('transaksi/buku-keuangan', 'index');
            Route::any('bukukeuangan', 'index');
            Route::any('bukukeuangan/index/{segmen?}', 'index');
            Route::any('bukukeuangan/tampil/{segmen?}', 'tampil');
            Route::post('bukukeuangan/hapus/{segmen?}', 'hapus');
            Route::post('bukukeuangan/update/{segmen?}', 'update');
            Route::post('bukukeuangan/simpan/{segmen?}', 'simpan');
            Route::post('bukukeuangan/tambah/{segmen?}', 'tambah');
            Route::post('bukukeuangan/list_hapus/{segmen?}', 'list_hapus');
            Route::any('bukukeuangan/cetak/{segmen?}', 'cetak');
        });

        /* Laporan */
        Route::controller(LaporanController::class)->group(function () {
            Route::any('laporan/laporan-pembelian', 'laporan_pembelian');
            Route::any('laporan/laporan-pembelian-tampil', 'laporan_pembelian_tampil');
            Route::any('laporan/laporan-penjualan', 'laporan_penjualan');
            Route::any('laporan/laporan-penjualan-tampil', 'laporan_penjualan_tampil');
            Route::any('laporan/laporan-piutang', 'laporan_piutang');
            Route::any('laporan/laporan-piutang-tampil', 'laporan_piutang_tampil');
            Route::any('laporan/laporan-buku-keuangan', 'laporan_buku_keuangan');
            Route::any('laporan/laporan-buku-keuangan-tampil', 'laporan_buku_keuangan_tampil');
            Route::any('laporan', 'index');
            Route::any('laporan/index/{segmen?}', 'index');
            Route::any('laporan/laporan_penjualan/{segmen?}', 'laporan_penjualan');
            Route::any('laporan/laporan_penjualan_tampil/{segmen?}', 'laporan_penjualan_tampil');
            Route::any('laporan/laporan_piutang/{segmen?}', 'laporan_piutang');
            Route::any('laporan/laporan_piutang_tampil/{segmen?}', 'laporan_piutang_tampil');
            Route::any('laporan/laporan_pembelian/{segmen?}', 'laporan_pembelian');
            Route::any('laporan/laporan_pembelian_tampil/{segmen?}', 'laporan_pembelian_tampil');
            Route::any('laporan/laporan_buku_keuangan/{segmen?}', 'laporan_buku_keuangan');
            Route::any('laporan/laporan_buku_keuangan_tampil/{segmen?}', 'laporan_buku_keuangan_tampil');
            Route::any('laporan/get_pengirim/{segmen?}', 'get_pengirim');
        });

        /* Setting (superadmin) */
        Route::controller(SettingController::class)->group(function () {
            Route::any('setting/langganan/{segmen?}', 'langganan');
            Route::any('setting/setting-backup', 'setting_backup');
            Route::any('setting/setting-maintenance', 'setting_maintenance');
            Route::any('setting/langganan_tampil/{segmen?}', 'langganan_tampil');
            Route::post('setting/langganan_renew/{segmen?}', 'langganan_renew');
            Route::any('setting/setting_backup/{segmen?}', 'setting_backup');
            Route::any('setting/setting_backup_tampil/{segmen?}', 'setting_backup_tampil');
            Route::post('setting/setting_backup_on/{segmen?}', 'setting_backup_on');
            Route::post('setting/setting_backup_off/{segmen?}', 'setting_backup_off');
            Route::any('setting/setting_maintenance/{segmen?}', 'setting_maintenance');
            Route::any('setting/setting_maintenance_tampil/{segmen?}', 'setting_maintenance_tampil');
            Route::post('setting/setting_maintenance_on/{segmen?}', 'setting_maintenance_on');
            Route::post('setting/setting_maintenance_off/{segmen?}', 'setting_maintenance_off');
        });

        /* Akun */
        Route::controller(AkunController::class)->group(function () {
            Route::any('akun/ganti-password', 'ganti_password');
            Route::any('akun/tentang-software', 'tentang_software');
            Route::any('akun', 'index');
            Route::any('akun/index/{segmen?}', 'index');
            Route::any('akun/ganti_password/{segmen?}', 'ganti_password');
            Route::post('akun/ganti_password_update/{segmen?}', 'ganti_password_update');
            Route::any('akun/ganti_password_pass_old_error/{segmen?}', 'ganti_password_pass_old_error');
            Route::any('akun/ganti_password_pass_not_same/{segmen?}', 'ganti_password_pass_not_same');
            Route::any('akun/ganti_password_success/{segmen?}', 'ganti_password_success');
            Route::any('akun/tentang_software/{segmen?}', 'tentang_software');
            Route::any('akun/logout/{segmen?}', 'logout');
            Route::any('akun/rekening/{segmen?}', 'rekening');
            Route::any('akun/rekening_tampil/{segmen?}', 'rekening_tampil');
            Route::post('akun/rekening_simpan/{segmen?}', 'rekening_simpan');
            Route::post('akun/rekening_pilih/{id}/{segmen?}', 'rekening_pilih');
            Route::post('akun/rekening_update/{segmen?}', 'rekening_update');
            Route::post('akun/rekening_hapus/{segmen?}', 'rekening_hapus');
        });
    });
});
