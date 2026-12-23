<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Dasar semua model hasil konversi dari CodeIgniter 3.
 * Nama method (make_datatables, get_filtered_data, simpan_data, dst) sengaja dipertahankan.
 */
abstract class BaseModel extends Model
{
    protected $guarded = [];

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    /** Kolom untuk pengurutan DataTables (indeks = nomor kolom tabel) */
    protected array $order_kolom = [];

    /** Asal parameter DataTables: "query" (GET) atau "post" */
    protected string $sumber = 'query';

    /** Query daftar DataTables (filter pencarian + urutan) */
    protected function query_tampil(): Builder
    {
        return DB::table($this->table);
    }

    /** Query seluruh data tanpa filter pencarian */
    protected function semua_data(): Builder
    {
        return DB::table($this->table);
    }

    public function make_datatables()
    {
        $query = $this->query_tampil();
        $length = $this->param('length');
        $start = $this->param('start');
        if ($length !== null && $start !== null && $length != -1) {
            $query->limit((int) $length)->offset((int) $start);
        }

        return $query->get();
    }

    public function get_filtered_data()
    {
        return $this->query_tampil()->reorder()->count();
    }

    public function get_all_data()
    {
        return $this->semua_data()->count();
    }

    public function simpan_data($tabel, $data)
    {
        DB::table($tabel)->insert($data);

        return DB::getPdo()->lastInsertId();
    }

    public function update_data($tabel, $data, $where)
    {
        return DB::table($tabel)->where($where)->update($data);
    }

    public function hapus_data($tabel, $where)
    {
        return DB::table($tabel)->where($where)->delete();
    }

    /* ------------------------------------------------------------------ */

    protected function param(string $nama)
    {
        $semua = $this->sumber === 'post' ? request()->post() : request()->query();

        return $semua[$nama] ?? null;
    }

    /** Kata pencarian DataTables, null bila tidak dikirim */
    protected function kata_cari()
    {
        return $this->param('search')['value'] ?? null;
    }

    /** LIKE '%nilai%' dengan karakter % dan _ dianggap teks biasa (sama seperti Query Builder CI3) */
    protected function like(Builder $query, string $kolom, $nilai, string $boolean = 'or'): Builder
    {
        $nilai = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], (string) $nilai);

        return $query->whereRaw($query->getGrammar()->wrap($kolom)." LIKE ? ESCAPE '!'", ["%$nilai%"], $boolean);
    }

    /** Urutan dari DataTables; bila tidak dikirim pakai urutan bawaan [kolom => arah] */
    protected function urutkan(Builder $query, array $bawaan): Builder
    {
        $order = $this->param('order');
        if ($order !== null) {
            $kolom = $this->order_kolom[$order[0]['column'] ?? ''] ?? null;
            if ($kolom) {
                $query->orderBy($kolom, strtoupper(trim($order[0]['dir'] ?? '')) === 'DESC' ? 'desc' : 'asc');
            }

            return $query;
        }
        foreach ($bawaan as $kolom => $arah) {
            $query->orderBy($kolom, $arah);
        }

        return $query;
    }
}
