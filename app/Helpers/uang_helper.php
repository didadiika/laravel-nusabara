<?php

function uangRp($angka)
{
    $hasil = "Rp ".number_format($angka,0,',','.');

    return $hasil;
}
function uang($angka)
{
    $angka = (int) $angka;
    $hasil = number_format($angka,0,',','.');
    if($angka < 0) {
        $hasil = "-".number_format(abs($angka),0,',','.');
    }

    return $hasil;
}

function uangDecimal($angka)
{
    $hasil = number_format($angka,2,',','.');
    if($angka < 0) {
        $hasil = "(".number_format(abs($angka),0,',','.').")";
    }

    return $hasil;
}

function uangPecah($uang)
{

    $hasil = str_replace(".","",$uang);

    return $hasil;
}

function uangPecahDecimal($uang)
{

    $uang = str_replace(".","",$uang);
    $hasil = str_replace(",",".",$uang);

    return $hasil;
}

function uangRpBiasa($uangRp)
{
    list($matauang,$uang) = explode(" ",$uangRp);

    $hasil = str_replace(".","",$uang);

    return $hasil;
}

function terbilang($x)
{
    $x = (int) $x;
    $angka = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];

    if ($x < 12) {
        return " " . $angka[$x];
    } elseif ($x < 20) {
        return terbilang($x - 10) . " belas";
    } elseif ($x < 100) {
        return terbilang($x / 10) . " puluh" . terbilang($x % 10);
    } elseif ($x < 200) {
        return "seratus" . terbilang($x - 100);
    } elseif ($x < 1000) {
        return terbilang($x / 100) . " ratus" . terbilang($x % 100);
    } elseif ($x < 2000) {
        return "seribu" . terbilang($x - 1000);
    } elseif ($x < 1000000) {
        return terbilang($x / 1000) . " ribu" . terbilang($x % 1000);
    } elseif ($x < 1000000000) {
        return terbilang($x / 1000000) . " juta" . terbilang($x % 1000000);
    }
}

/* ---- Tambahan untuk modul penjualan pabrik ---- */
if(!function_exists('angka_id')) {
    /** Format angka Indonesia: 25190 -> 25.190 ; 825.87 (dec=2) -> 825,87 */
    function angka_id($angka, $desimal = 0)
    {
        return number_format((float)$angka, $desimal, ',', '.');
    }
}
if(!function_exists('angka_input')) {
    /** Nilai mentah untuk value input AutoNumeric: 25190 -> "25190", 825.87 -> "825.87" */
    function angka_input($angka)
    {
        $h = number_format((float)$angka, 2, '.', '');
        return substr($h, -3) == '.00' ? substr($h, 0, -3) : rtrim($h, '0');
    }
}
if(!function_exists('angka_kurung')) {
    /** Angka negatif ditulis dalam kurung seperti Excel: -36849400 -> (36.849.400) */
    function angka_kurung($angka, $desimal = 0)
    {
        if((float)$angka < 0) {
            return "(".number_format(abs((float)$angka), $desimal, ',', '.').")";
        }
        return number_format((float)$angka, $desimal, ',', '.');
    }
}
if(!function_exists('angka_kosong')) {
    /** Seperti angka_kurung, tetapi nol ditampilkan "-" */
    function angka_kosong($angka, $desimal = 0)
    {
        return round((float)$angka, $desimal) == 0 ? "-" : angka_kurung($angka, $desimal);
    }
}
