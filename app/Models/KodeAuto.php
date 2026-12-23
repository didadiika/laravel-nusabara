<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

/*
*	-- Class kode otomatis --
*
*	Penulis : Ayatullah Wahyu Handika
*	Startup	: Paus Menari Developer
*	Tanggal	: 2 November 2019
*	Telepon	: 08574099355
*	Email 	: didadiika@gmail.com
*
*/

class KodeAuto
{
    public function kd_angka($nama_tabel,$nama_kolom)
    {
        $data = DB::table($nama_tabel)->select($nama_kolom)->orderBy($nama_kolom, "desc")->limit(1)->get();
        $hasil = $data->first();
        $jumlah_data = count($data);

        if($jumlah_data > 0) {
            $kode = $hasil->$nama_kolom;
            $kode = intval($kode) + 1;
        } else {
            $kode = 1;
        }

        return $kode;

    }

    public function kd_angka_perulangan($nama_tabel,$nama_kolom)
    {
        $data = DB::table($nama_tabel)->select($nama_kolom)->orderBy($nama_kolom, "desc")->limit(1)->get();
        $hasil = $data->first();
        $jumlah_data = count($data);

        $panjang_kolom = $this->panjang_kolom($nama_tabel, $nama_kolom);

        if($jumlah_data > 0) {

            $kode_terakhir = ltrim($hasil->$nama_kolom, '0');
            $kode_baru = intval($kode_terakhir) + 1;
            $panjang_kode_baru = strlen($kode_baru);
            $panjang_perulangan = $panjang_kolom-($panjang_kode_baru);

            $tmp = "";
            for($i=0; $i < $panjang_perulangan; $i++) {
                $tmp = $tmp."0";
            }

            $kode = $tmp.$kode_baru;
        } else {
            $kode_baru = 1;
            $panjang_kode_baru = strlen($kode_baru);
            $panjang_perulangan = $panjang_kolom-($panjang_kode_baru);

            $tmp = "";
            for($i=0; $i < $panjang_perulangan; $i++) {
                $tmp = $tmp."0";
            }
            $kode = $tmp.$kode_baru;
        }
        return $kode;

    }

    public function kd_angka_inisial($nama_tabel, $nama_kolom, $inisial)
    {

        $data = DB::table($nama_tabel)->select($nama_kolom)->where($nama_kolom, "like", "$inisial%")->orderBy($nama_kolom, "desc")->limit(1)->get();
        $jumlah_data = count($data);
        $hasil = $data->first();

        $panjang_inisial = strlen($inisial);

        $panjang_kolom = $this->panjang_kolom($nama_tabel, $nama_kolom);

        if($jumlah_data > 0) {

            $kode_terakhir = $hasil->$nama_kolom;
            $kode_terakhir = substr($kode_terakhir,$panjang_inisial,$panjang_kolom-$panjang_inisial);
            $kode_baru = intval($kode_terakhir) + 1;
            $panjang_kode_baru = strlen($kode_baru);
            $panjang_perulangan = $panjang_kolom-($panjang_inisial+$panjang_kode_baru);

            $tmp = "";
            for($i=0; $i < $panjang_perulangan; $i++) {
                $tmp = $tmp."0";
            }

            $kode = $inisial.$tmp.$kode_baru;
        } else {
            $kode_baru = 1;
            $panjang_kode_baru = strlen($kode_baru);
            $panjang_perulangan = $panjang_kolom-($panjang_inisial+$panjang_kode_baru);

            $tmp = "";
            for($i=0; $i < $panjang_perulangan; $i++) {
                $tmp = $tmp."0";
            }
            $kode = $inisial.$tmp.$kode_baru;
        }
        return $kode;

    }

    /** Panjang maksimal kolom, mis. varchar(20) -> 20 */
    private function panjang_kolom($nama_tabel, $nama_kolom)
    {
        foreach (DB::select("SHOW COLUMNS FROM `$nama_tabel`") as $kol) {
            if ($kol->Field == $nama_kolom && preg_match('/\((\d+)/', $kol->Type, $m)) {
                return (int) $m[1];
            }
        }

        return 0;
    }
}
