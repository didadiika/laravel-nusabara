<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class GajiModel extends BaseModel
{
    protected $table = 'karyawan_abs';

    protected $primaryKey = 'id_ka';

    protected array $order_kolom = [null, 'karyawan_abs.tanggal', 'karyawan_abs.keterangan', 'karyawan_abs.total', 'karyawan_abs.status', null, null];

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                $this->like($q, 'karyawan_abs.tanggal', substr($cari, 6, 4)."-".substr($cari, 3, 2)."-".substr($cari, 0, 2));
                $this->like($q, 'karyawan_abs.keterangan', $cari);
                $this->like($q, 'karyawan_abs.total', $cari);
                $this->like($q, 'karyawan_abs.status', $cari);
            });
        }

        return $this->urutkan($query, ['karyawan_abs.tanggal' => 'DESC']);
    }

    public function tampil_data_edit($id)
    {
        return DB::table('invoice')->where('invoice.id_invoice', $id)->get();
    }

    public function tampil_keranjang($id)
    {
        return DB::table('invoice_d')->where('id_invoice', $id)->get();
    }

    public function cari_total($id)
    {
        return DB::select("select sum(sub_total) as total from invoice_d where id_invoice=? ", [$id]);
    }

    /** Jenis gaji untuk rincian slip (Payroll) */
    public function tampil_semua_gaji()
    {
        return DB::table('gaji')->orderBy('nama_gaji')->get();
    }

    /** Nominal gaji harian sesuai jabatan pegawai */
    public function tampil_gaji_harian_jabatan($id_pegawai)
    {
        return DB::table('pegawai')
            ->select('jabatan.nominal')
            ->join('jabatan', 'jabatan.id_jabatan', '=', 'pegawai.id_jabatan')
            ->where('pegawai.id_pegawai', $id_pegawai)
            ->get();
    }
}
