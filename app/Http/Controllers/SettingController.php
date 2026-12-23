<?php

namespace App\Http\Controllers;

use App\Models\HostingModel;
use App\Models\SettingBackupModel;
use App\Models\SistemSettingModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function langganan()
    {
        $html = '';

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.setting.langganan');
            $html .= view('superadmin.template.footer');

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.beranda');
            $html .= view('admin.template.footer');
        }

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */

        return $html;
    }

    public function langganan_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $hosting_model = new HostingModel();
        $kain = $hosting_model->make_datatables();
        $data = array();
        $start = $request->post("start", 0);
        $no = $start + 1;
        foreach($kain as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->provider);
            $sub_array[] = e($r->email);
            $sub_array[] = tgl_pecah($r->masa_berlaku);
            $sub_array[] = '<a href="javascript:;" class="btn btn-xs btn-primary item_renew" data="'.e($r->id_hosting).'">Perpanjang 1 Bulan</a>';
            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $hosting_model->get_all_data(),
            "recordsFiltered" 	=> $hosting_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function langganan_renew(Request $request)
    {
        $id = $request->post('id');

        $q = DB::select("select * from hosting where id_hosting=? ", [$id]);
        if(count($q) > 0) {
            foreach($q as $r) {
                $masa_berlaku_awal = $r->masa_berlaku;
                $tahun = substr($r->masa_berlaku,0,4);
                $bulan = substr($r->masa_berlaku,5,2) + 1;
                $tanggal = substr($r->masa_berlaku,8,2);
                if($bulan > 12) {
                    $tahun = $tahun + 1;
                    $bulan = 1;
                }
                $masa_berlaku_baru = $tahun."-".$bulan."-".$tanggal;
            }

            $data = array("masa_berlaku"=>$masa_berlaku_baru);
            $where = array("id_hosting"=>$id);

            $hosting_model = new HostingModel();
            $hosting_model->update_data("hosting",$data,$where);
        }

        return redirect('setting/langganan');

    }

    public function setting_backup()
    {
        $html = '';

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.setting.setting-backup');
            $html .= view('superadmin.template.footer');

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.beranda');
            $html .= view('admin.template.footer');
        }

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */

        return $html;
    }

    public function setting_backup_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $SettingBackup_model = new SettingBackupModel();
        $kain = $SettingBackup_model->make_datatables();
        $data = array();
        $start = $request->post("start", 0);
        $no = $start + 1;
        foreach($kain as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->switch);
            $sub_array[] = e($r->day_backup);
            if($r->switch == "On") {
                $sub_array[] = '<a href="javascript:;" class="btn btn-xs btn-danger item_off" data="'.e($r->id).'">Matikan</a>';
            } else {
                $sub_array[] = '<a href="javascript:;" class="btn btn-xs btn-primary item_on" data="'.e($r->id).'">Hidupkan</a>';
            }

            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $SettingBackup_model->get_all_data(),
            "recordsFiltered" 	=> $SettingBackup_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function setting_backup_on(Request $request)
    {
        $id = $request->post('id');
        $data = array("switch"=>"On");
        $where = array("id"=>$id);

        $SettingBackup_model = new SettingBackupModel();
        $SettingBackup_model->update_data("backup_setting",$data,$where);

        return redirect('setting/setting-backup');

    }

    public function setting_backup_off(Request $request)
    {
        $id = $request->post('id');
        $data = array("switch"=>"Off");
        $where = array("id"=>$id);

        $SettingBackup_model = new SettingBackupModel();
        $SettingBackup_model->update_data("backup_setting",$data,$where);

        return redirect('setting/setting-backup');

    }

    public function setting_maintenance()
    {
        $html = '';

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.setting.setting-maintenance');
            $html .= view('superadmin.template.footer');

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.beranda');
            $html .= view('admin.template.footer');
        }

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */

        return $html;
    }

    public function setting_maintenance_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $SistemSetting_model = new SistemSettingModel();
        $kain = $SistemSetting_model->make_datatables();
        $data = array();
        $start = $request->post("start", 0);
        $no = $start + 1;
        foreach($kain as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->maintenance);
            if($r->maintenance == "On") {
                $sub_array[] = '<a href="javascript:;" class="btn btn-xs btn-primary item_off" data="'.e($r->id).'">Masuk Mode Normal</a>';
            } else {
                $sub_array[] = '<a href="javascript:;" class="btn btn-xs btn-warning item_on" data="'.e($r->id).'">Masuk Mode Maintenance</a>';
            }

            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $SistemSetting_model->get_all_data(),
            "recordsFiltered" 	=> $SistemSetting_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function setting_maintenance_on(Request $request)
    {
        $id = $request->post('id');
        $data = array("maintenance"=>"On");
        $where = array("id"=>$id);

        $SistemSetting_model = new SistemSettingModel();
        $SistemSetting_model->update_data("app_settings",$data,$where);

        return redirect('setting/setting-maintenance');

    }

    public function setting_maintenance_off(Request $request)
    {
        $id = $request->post('id');
        $data = array("maintenance"=>"Off");
        $where = array("id"=>$id);

        $SistemSetting_model = new SistemSettingModel();
        $SistemSetting_model->update_data("app_settings",$data,$where);

        return redirect('setting/setting-maintenance');

    }
}
