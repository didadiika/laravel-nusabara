<?php

namespace App\Libraries;

use Illuminate\Support\Facades\DB;

/**
 * Pengganti $this->dbutil->backup() + library Zip CodeIgniter.
 * Hasil: isi file .zip berisi satu file .sql (struktur + data semua tabel).
 */
class BackupDatabase
{
    public function backup(array $config = []): string
    {
        $namaFile = $config['filename'] ?? 'database.sql';

        return $this->zip($namaFile, $this->sql());
    }

    private function sql(): string
    {
        $pdo = DB::getPdo();
        $output = '';
        $tabel = array_map(fn ($r) => array_values((array) $r)[0], DB::select('SHOW TABLES'));

        foreach ($tabel as $t) {
            $q = '`'.str_replace('`', '``', $t).'`';
            $create = array_values((array) DB::selectOne("SHOW CREATE TABLE $q"));

            $output .= "#\n# TABLE STRUCTURE FOR: $t\n#\n\n";
            $output .= "DROP TABLE IF EXISTS $q;\n\n";
            $output .= $create[1].";\n\n";

            $angka = [];
            foreach (DB::select("SHOW COLUMNS FROM $q") as $k) {
                $angka[$k->Field] = (bool) preg_match('/^(tinyint|smallint|mediumint|int)\b/i', $k->Type);
            }

            $ada = false;
            foreach (DB::table($t)->cursor() as $baris) {
                $ada = true;
                $kolom = $nilai = [];
                foreach ((array) $baris as $k => $v) {
                    $kolom[] = '`'.str_replace('`', '``', $k).'`';
                    $nilai[] = $v === null ? 'NULL' : (($angka[$k] ?? false) ? $v : $pdo->quote((string) $v));
                }
                $output .= "INSERT INTO $q (".implode(', ', $kolom).') VALUES ('.implode(', ', $nilai).");\n";
            }
            if ($ada) {
                $output .= "\n\n";
            }
        }

        return $output;
    }

    private function zip(string $nama, string $data): string
    {
        $d = getdate();
        $jam = ($d['hours'] << 11) + ($d['minutes'] << 5) + intdiv($d['seconds'], 2);
        $tgl = (($d['year'] - 1980) << 9) + ($d['mon'] << 5) + $d['mday'];
        $isi = gzdeflate($data);

        $info = pack('vvVVVvv', $jam, $tgl, crc32($data), strlen($isi), strlen($data), strlen($nama), 0);
        $lokal = "\x50\x4b\x03\x04\x14\x00\x00\x00\x08\x00".$info.$nama.$isi;
        $direktori = "\x50\x4b\x01\x02\x00\x00\x14\x00\x00\x00\x08\x00".$info.pack('vvvVV', 0, 0, 0, 32, 0).$nama;

        return $lokal.$direktori."\x50\x4b\x05\x06\x00\x00\x00\x00"
            .pack('vvVV', 1, 1, strlen($direktori), strlen($lokal))."\x00\x00";
    }
}
