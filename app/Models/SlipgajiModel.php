<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class SlipgajiModel extends BaseModel
{
    protected $table = 'gaji_slip';

    protected $primaryKey = 'id_gaji_slip';

    protected string $sumber = 'post';

    protected array $order_kolom = [null, 'gaji_slip.no_slip', 'gaji_slip.tahun', 'gaji_slip.minggu_ke', 'pegawai.nama_pegawai', 'gaji_slip.total', null, null];

    protected function semua_data(): Builder
    {
        return DB::table('gaji_slip')
            ->select('gaji_slip.*', 'pegawai.nama_pegawai')
            ->leftJoin('pegawai', 'pegawai.id_pegawai', '=', 'gaji_slip.id_pegawai')
            ->whereNull('gaji_slip.deleted_at');
    }

    protected function query_tampil(): Builder
    {
        $query = $this->semua_data();

        $cari = $this->kata_cari();
        if ($cari !== null) {
            $query->where(function ($q) use ($cari) {
                foreach (['gaji_slip.no_slip', 'gaji_slip.tahun', 'gaji_slip.bulan', 'gaji_slip.minggu_ke', 'pegawai.nama_pegawai', 'gaji_slip.total', 'gaji_slip.status'] as $kolom) {
                    // kolom boleh kosong (mis. no_slip sebelum disimpan)
                    $this->like($q, $kolom, $cari);
                }
            });
        }

        return $this->urutkan($query, ['gaji_slip.created_at' => 'DESC']);
    }

    /** Slip + data pegawai dan jabatannya */
    public function tampil_data_edit($id)
    {
        return DB::table('gaji_slip')
            ->select('gaji_slip.*', 'pegawai.nama_pegawai', 'pegawai.alamat', 'jabatan.jabatan', 'jabatan.nominal', 'jabatan.id_gaji')
            ->leftJoin('pegawai', 'pegawai.id_pegawai', '=', 'gaji_slip.id_pegawai')
            ->leftJoin('jabatan', 'jabatan.id_jabatan', '=', 'pegawai.id_jabatan')
            ->where('gaji_slip.id_gaji_slip', $id)
            ->whereNull('gaji_slip.deleted_at')
            ->get();
    }

    /** Rincian gaji dalam satu slip */
    public function tampil_list_gaji_slip($id)
    {
        return DB::table('detail_gaji_slip')
            ->select('detail_gaji_slip.*', 'gaji.nama_gaji')
            ->leftJoin('gaji', 'gaji.id_gaji', '=', 'detail_gaji_slip.id_gaji')
            ->where('detail_gaji_slip.id_gaji_slip', $id)
            ->orderBy('detail_gaji_slip.created_at')
            ->get();
    }

    public function cek_slip_ganda($id_pegawai, $tahun, $bulan, $minggu)
    {
        return DB::table('gaji_slip')
            ->where(['id_pegawai' => $id_pegawai, 'tahun' => $tahun, 'bulan' => $bulan, 'minggu_ke' => $minggu])
            ->whereNull('deleted_at')
            ->get();
    }

    public function cari_total($tabel, $id)
    {
        return DB::table($tabel)->selectRaw('COALESCE(SUM(sub_total),0) as total')->where('id_gaji_slip', $id)->get();
    }
}
