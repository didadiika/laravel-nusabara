<?php

namespace App\Http\Controllers;

use App\Libraries\BackupDatabase;
use App\Models\BackupModel;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $backup_model = new BackupModel();
        $status = "Off";
        $q = DB::select("select * from backup_setting order by id desc limit 1");
        if(count($q) > 0) {
            foreach($q as $r) {
                $status = $r->switch;
                $hari_backup = $r->day_backup;
            }
        }

        if($status == "On") {
            #Periksa backup hari ini
            $tanggal_hari_ini = date("Y-m-d");
            $data = $backup_model->tampil_data($tanggal_hari_ini);
            $jumlah = count($data);

            if($jumlah <= 1) {
                #Membuat backup pertama dan kedua pada hari ini#

                $config = array(
                    'format'	=> 'zip',
                    'filename'	=> 'database.sql'
                );

                $backup = (new BackupDatabase())->backup($config);
                $folder = date("Y-m-d");
                $folder_penuh = base_path('backup-auto-db/').$folder;
                if(!is_dir($folder_penuh)) {
                    mkdir($folder_penuh, 0755, true);
                }
                $save = $folder_penuh.'/backup-'.date("ymdHis").'-db.zip';

                file_put_contents($save, $backup, LOCK_EX);
                #simpan ke database
                $data = array("id_backup"=>id_primary(),
                    "date_time"=>date("Y-m-d H:i:s"),
                    "folder"=>$folder_penuh,
                    "nama_file"=>substr($save,strlen($folder_penuh)+1),
                    "link_file"=>$save);
                $backup_model->simpan_data("backup_db",$data);

            } else if($jumlah > 1) {
                #Update berkala data backup kedua pada hari ini#
                $d = $backup_model->tampil_data_hari(date("Y-m-d"));
                if(count($d) > 0) {
                    $counter = 0;
                    foreach($d as $r) {
                        if($counter > 0) {
                            $nama_file = $r->link_file;
                            $id_backup = $r->id_backup;
                            unlink($nama_file);
                            $where = array("id_backup"=>$id_backup);
                            $tabel = "backup_db";
                            $backup_model->hapus_data($tabel,$where);
                        }
                        $counter++;
                    }

                    $config = array(
                        'format'	=> 'zip',
                        'filename'	=> 'database.sql'
                    );

                    $backup = (new BackupDatabase())->backup($config);
                    $folder = date("Y-m-d");
                    $folder_penuh = base_path('backup-auto-db/').$folder;
                    if(!is_dir($folder_penuh)) {
                        mkdir($folder_penuh, 0755, true);
                    }
                    $save = $folder_penuh.'/backup-'.date("ymdHis").'-db.zip';

                    file_put_contents($save, $backup, LOCK_EX);
                    #simpan ke database
                    $data = array("id_backup"=>id_primary(),
                        "date_time"=>date("Y-m-d H:i:s"),
                        "folder"=>$folder_penuh,
                        "nama_file"=>substr($save,strlen($folder_penuh)+1),
                        "link_file"=>$save);
                    $backup_model->simpan_data("backup_db",$data);
                }
            }
            #hapus data backup lebih dari batas hari
            $hari_backup = $hari_backup * 24 * 60 * 60;
            $batas = time() - $hari_backup;
            $batas = date("Y-m-d H:i:s",$batas);

            $d = $backup_model->tampil_data_agregat($batas);
            if(count($d) > 0) {
                foreach($d as $r) {
                    $nama_file = $r->link_file;
                    $id_backup = $r->id_backup;
                    unlink($nama_file);
                    $periksa_file_dalam_folder = (count(glob("$r->folder/*")) === 0) ? 'Empty' : 'Not empty';
                    if($periksa_file_dalam_folder == "Empty") {
                        rmdir($r->folder);
                    }
                    $where = array("id_backup"=>$id_backup);
                    $tabel = "backup_db";
                    $backup_model->hapus_data($tabel,$where);
                }
            }
        }

    }
}
