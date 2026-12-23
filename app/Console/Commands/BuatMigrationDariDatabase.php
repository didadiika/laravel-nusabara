<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Menulis file migration untuk semua tabel pada database yang sedang dipakai (.env).
 * Hanya MEMBACA struktur database; tidak mengubah tabel maupun data.
 */
class BuatMigrationDariDatabase extends Command
{
    protected $signature = 'migration:dari-database {--ulang : Timpa file hasil sebelumnya} {--folder= : Folder tujuan (bawaan database/migrations)}';

    protected $description = 'Membuat file migration dari struktur semua tabel yang ada di database';

    /** Awalan nama file: lebih awal dari migration lain supaya dijalankan lebih dulu */
    private const AWALAN = '2026_01_01_';

    /** Tabel yang dibutuhkan menu aplikasi */
    private const DIBUTUHKAN = ['users', 'account', 'app_settings', 'suppliers', 'customers', 'products', 'cost_types',
        'purchases', 'purchase_details', 'purchase_payments', 'purchase_costs', 'sales', 'sale_details', 'sale_payments',
        'backup_db', 'backup_setting'];

    public function handle(): int
    {
        $folder = $this->option('folder') ?: database_path('migrations');
        File::ensureDirectoryExists($folder);

        $lama = File::glob($folder.'/'.self::AWALAN.'*_buat_tabel_*.php');
        if ($lama && ! $this->option('ulang')) {
            $this->error('Migration hasil perintah ini sudah ada ('.count($lama).' file). Pakai --ulang untuk membuat ulang.');

            return self::FAILURE;
        }

        $tabel = [];
        foreach (DB::select('SHOW TABLE STATUS') as $t) {
            if ($t->Engine !== null && $t->Name !== 'migrations') {
                $tabel[$t->Name] = $t;
            }
        }
        if (! $tabel) {
            $this->error('Tidak ada tabel di database "'.DB::getDatabaseName().'". Periksa DB_DATABASE di file .env.');

            return self::FAILURE;
        }

        $fk = $this->foreignKey();
        $isi = [];
        foreach ($this->urutkan(array_keys($tabel), $fk) as $nama) {
            $isi[$nama] = $this->file($nama, $tabel[$nama], $fk[$nama] ?? []);
        }

        // File lama baru dihapus setelah semua tabel berhasil dibaca
        File::delete($lama);
        $no = 0;
        foreach ($isi as $nama => $kode) {
            $file = self::AWALAN.sprintf('%06d', ++$no).'_buat_tabel_'.preg_replace('/\W+/', '_', strtolower($nama)).'.php';
            File::put($folder.'/'.$file, $kode);
            $this->line('  '.$file);
        }
        $this->info("$no migration dibuat dari database \"".DB::getDatabaseName().'".');

        if ($kurang = array_diff(self::DIBUTUHKAN, array_map('strtolower', array_keys($tabel)))) {
            $this->warn('Tabel ini dibutuhkan aplikasi tetapi TIDAK ADA di database: '.implode(', ', $kurang).'. Jalankan php artisan migrate.');
        }
        foreach (DB::select("SHOW FULL TABLES WHERE Table_type = 'VIEW'") as $v) {
            $this->warn('View belum ikut dibuat: '.array_values((array) $v)[0]);
        }
        foreach (DB::select('SHOW TRIGGERS') as $v) {
            $this->warn('Trigger belum ikut dibuat: '.$v->Trigger);
        }

        return self::SUCCESS;
    }

    private function file(string $nama, object $status, array $fk): string
    {
        $collation = $this->collation($status->Collation);
        $baris = [
            '$t->engine('.$this->str($status->Engine).');',
            '$t->charset('.$this->str(explode('_', $collation)[0]).');',
            '$t->collation('.$this->str($collation).');',
            '',
        ];

        $index = $this->index($nama);
        $kolom = DB::select('SHOW FULL COLUMNS FROM '.$this->q($nama));
        $auto = null;
        foreach ($kolom as $k) {
            if (str_contains($k->Extra, 'auto_increment')) {
                $auto = $k->Field;
            }
        }
        // Laravel otomatis menjadikan kolom auto increment sebagai primary key
        $primaryAuto = $auto !== null && array_column($index['PRIMARY']['kolom'] ?? [], 'nama') === [$auto];
        foreach ($kolom as $k) {
            $baris[] = $this->kolom($k, $status->Collation, $primaryAuto);
        }

        if ($auto !== null && ! $primaryAuto) {
            throw new \RuntimeException("Tabel $nama: kolom auto increment \"$auto\" bukan primary key tunggal, belum didukung.");
        }

        $baris[] = '';
        $setelah = [];
        foreach ($index as $namaIndex => $i) {
            if ($namaIndex === 'PRIMARY') {
                if (! $primaryAuto) {
                    $baris[] = '$t->primary('.$this->daftar(array_column($i['kolom'], 'nama')).');';
                }
                continue;
            }
            if (array_filter(array_column($i['kolom'], 'panjang')) && $i['jenis'] !== 'fullText') {
                // Index sebagian kolom, mis. nama(100)
                $kol = implode(', ', array_map(fn ($c) => $this->q($c['nama']).($c['panjang'] ? "({$c['panjang']})" : ''), $i['kolom']));
                $setelah[] = 'DB::statement('.$this->str('ALTER TABLE '.$this->q($nama).' ADD '.($i['jenis'] === 'unique' ? 'UNIQUE ' : '').'INDEX '.$this->q($namaIndex)." ($kol)").');';
                continue;
            }
            $baris[] = '$t->'.$i['jenis'].'('.$this->daftar(array_column($i['kolom'], 'nama')).', '.$this->str($namaIndex).');';
        }
        foreach ($fk as $namaFk => $f) {
            $baris[] = '$t->foreign('.$this->daftar($f['kolom']).', '.$this->str($namaFk).')->references('.$this->daftar($f['ref']).')->on('.$this->str($f['tabel']).')'
                .'->onDelete('.$this->str($f['delete']).')->onUpdate('.$this->str($f['update']).');';
        }
        while (end($baris) === '') {
            array_pop($baris);
        }

        $sp = str_repeat(' ', 12);
        $isi = implode("\n", array_map(fn ($b) => $b === '' ? '' : $sp.$b, $baris));
        $lanjut = $setelah ? "\n".implode("\n", array_map(fn ($b) => '        '.$b, $setelah)) : '';
        $pakaiDb = $setelah || str_contains($isi, 'DB::raw') ? "use Illuminate\\Support\\Facades\\DB;\n" : '';
        $n = $this->str($nama);

        return <<<PHP
        <?php

        use Illuminate\\Database\\Migrations\\Migration;
        use Illuminate\\Database\\Schema\\Blueprint;
        {$pakaiDb}use Illuminate\\Support\\Facades\\Schema;

        return new class extends Migration
        {
            public function up(): void
            {
                // Tabel yang sudah ada beserta isinya tidak disentuh
                if (Schema::hasTable($n)) {
                    return;
                }

                Schema::create($n, function (Blueprint \$t) {
        $isi
                });$lanjut
            }

            public function down(): void
            {
                // Sengaja kosong supaya rollback tidak pernah menghapus data
            }
        };

        PHP;
    }

    private function kolom(object $k, ?string $collationTabel, bool $primaryAuto): string
    {
        preg_match('/^(\w+)(?:\((.*)\))?(.*)$/s', $k->Type, $m);
        [$jenis, $arg, $sisa] = [strtolower($m[1]), $m[2] ?? '', strtolower($m[3] ?? '')];
        $n = $this->str($k->Field);
        $auto = $primaryAuto && str_contains($k->Extra, 'auto_increment');

        $integer = ['tinyint' => 'tinyInteger', 'smallint' => 'smallInteger', 'mediumint' => 'mediumInteger', 'int' => 'integer', 'bigint' => 'bigInteger'];
        $polos = ['text' => 'text', 'tinytext' => 'tinyText', 'mediumtext' => 'mediumText', 'longtext' => 'longText',
            'date' => 'date', 'year' => 'year', 'json' => 'json', 'double' => 'double'];
        $waktu = ['datetime' => 'dateTime', 'timestamp' => 'timestamp', 'time' => 'time'];

        $adaZerofill = str_contains($sisa, 'zerofill');
        if (isset($integer[$jenis]) && ! $adaZerofill) {
            $kode = $jenis === 'tinyint' && $arg === '1' && ! str_contains($sisa, 'unsigned')
                ? ($auto ? "tinyInteger($n)" : "boolean($n)") : "{$integer[$jenis]}($n)";
            $kode .= str_contains($sisa, 'unsigned') ? '->unsigned()' : '';
            $kode .= $auto ? '->autoIncrement()' : '';
        } elseif ($jenis === 'decimal' && ! $adaZerofill) {
            $kode = "decimal($n, ".str_replace(',', ', ', $arg).')'.(str_contains($sisa, 'unsigned') ? '->unsigned()' : '');
        } elseif ($jenis === 'varchar' || $jenis === 'char') {
            $kode = ($jenis === 'char' ? 'char' : 'string')."($n, $arg)";
        } elseif (($jenis === 'enum' || $jenis === 'set') && ! preg_match("/''|\\\\/", $arg)) {
            $kode = "$jenis($n, [".str_replace("','", "', '", $this->enum($arg)).'])';
        } elseif (isset($waktu[$jenis])) {
            $kode = "{$waktu[$jenis]}($n".($arg !== '' ? ", $arg" : ($jenis === 'time' ? '' : ', 0')).')';
        } elseif (isset($polos[$jenis]) && $arg === '' && trim($sisa) === '') {
            $kode = "{$polos[$jenis]}($n)";
        } else {
            // Tipe lain (float, blob, bit, dst) ditulis apa adanya
            $kode = "rawColumn($n, ".$this->str($k->Type).')';
        }

        if ($k->Collation && $k->Collation !== $collationTabel) {
            $c = $this->collation($k->Collation);
            $kode .= '->charset('.$this->str(explode('_', $c)[0]).')->collation('.$this->str($c).')';
        }
        if ($k->Null === 'YES') {
            $kode .= '->nullable()';
        }

        $extra = strtolower($k->Extra);
        if (str_contains($extra, 'virtual generated') || str_contains($extra, 'stored generated') || str_contains($extra, 'persistent')) {
            throw new \RuntimeException("Kolom hasil rumus (generated) \"{$k->Field}\" belum didukung.");
        }
        $sekarang = $k->Default !== null && preg_match('/^current_timestamp(\(\d*\))?$/i', $k->Default);
        if ($sekarang) {
            $kode .= '->useCurrent()';
        } elseif ($k->Default !== null) {
            $kode .= '->default('.(str_contains($extra, 'default_generated') ? 'DB::raw('.$this->str("({$k->Default})").')' : $this->nilaiBawaan($k->Default)).')';
        }
        if (str_contains($extra, 'on update current_timestamp')) {
            $kode .= '->useCurrentOnUpdate()';
        }
        if ($k->Comment !== '') {
            $kode .= '->comment('.$this->str($k->Comment).')';
        }

        return "\$t->$kode;";
    }

    /** Laravel tidak meng-escape tanda petik pada nilai bawaan, jadi ditulis sebagai SQL mentah */
    private function nilaiBawaan(string $nilai): string
    {
        return preg_match("/['\\\\]/", $nilai) ? 'DB::raw('.$this->str(DB::getPdo()->quote($nilai)).')' : $this->str($nilai);
    }

    /** Nilai enum dari MySQL ('a','it''s') menjadi string PHP */
    private function enum(string $arg): string
    {
        preg_match_all("/'((?:[^']|'')*)'/", $arg, $m);

        return implode(',', array_map(fn ($v) => $this->str(str_replace("''", "'", $v)), $m[1]));
    }

    private function index(string $tabel): array
    {
        $hasil = [];
        foreach (DB::select('SHOW INDEX FROM '.$this->q($tabel)) as $i) {
            $jenis = match (true) {
                $i->Index_type === 'FULLTEXT' => 'fullText',
                $i->Index_type === 'SPATIAL' => 'spatialIndex',
                $i->Non_unique == 0 => 'unique',
                default => 'index',
            };
            $hasil[$i->Key_name]['jenis'] = $jenis;
            $hasil[$i->Key_name]['kolom'][] = ['nama' => $i->Column_name, 'panjang' => $i->Sub_part];
        }

        return $hasil;
    }

    private function foreignKey(): array
    {
        $hasil = [];
        $baris = DB::select('SELECT k.TABLE_NAME t, k.CONSTRAINT_NAME n, k.COLUMN_NAME c, k.REFERENCED_TABLE_NAME rt, k.REFERENCED_COLUMN_NAME rc,
                r.DELETE_RULE d, r.UPDATE_RULE u
            FROM information_schema.KEY_COLUMN_USAGE k
            JOIN information_schema.REFERENTIAL_CONSTRAINTS r
              ON r.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME = k.CONSTRAINT_NAME AND r.TABLE_NAME = k.TABLE_NAME
            WHERE k.TABLE_SCHEMA = DATABASE() AND k.REFERENCED_TABLE_NAME IS NOT NULL
            ORDER BY k.TABLE_NAME, k.CONSTRAINT_NAME, k.ORDINAL_POSITION');
        foreach ($baris as $b) {
            $f = &$hasil[$b->t][$b->n];
            $f['kolom'][] = $b->c;
            $f['ref'][] = $b->rc;
            $f['tabel'] = $b->rt;
            $f['delete'] = strtolower($b->d);
            $f['update'] = strtolower($b->u);
            unset($f);
        }

        return $hasil;
    }

    /** Tabel yang dirujuk foreign key dibuat lebih dulu */
    private function urutkan(array $tabel, array $fk): array
    {
        $hasil = [];
        $proses = [];
        $kunjungi = function ($t) use (&$kunjungi, &$hasil, &$proses, $fk) {
            if (in_array($t, $hasil, true)) {
                return;
            }
            if (isset($proses[$t])) {
                throw new \RuntimeException("Foreign key saling merujuk pada tabel $t, belum didukung.");
            }
            $proses[$t] = true;
            foreach ($fk[$t] ?? [] as $f) {
                if ($f['tabel'] !== $t) {
                    $kunjungi($f['tabel']);
                }
            }
            $hasil[] = $t;
        };
        sort($tabel);
        array_map($kunjungi, $tabel);

        return $hasil;
    }

    /** Nama collation yang dikenal MySQL maupun MariaDB (server lokal dan VPS bisa berbeda) */
    private function collation(string $c): string
    {
        $c = preg_replace('/^utf8mb3_/', 'utf8_', $c);

        return preg_match('/^utf8mb4_(\w*0900|uca1400)/', $c) ? 'utf8mb4_unicode_ci' : $c;
    }

    private function daftar(array $kolom): string
    {
        return count($kolom) === 1 ? $this->str($kolom[0]) : '['.implode(', ', array_map($this->str(...), $kolom)).']';
    }

    private function str(string $s): string
    {
        return var_export($s, true);
    }

    private function q(string $nama): string
    {
        return '`'.str_replace('`', '``', $nama).'`';
    }
}
