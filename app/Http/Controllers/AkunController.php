<?php

namespace App\Http\Controllers;

use App\Models\AkunModel;
use App\Models\BankModel;
use App\Models\LoginModel;
use App\Models\RekeningModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AkunController extends Controller
{
    public function index()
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
            $html .= view('superadmin.beranda');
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

    public function ganti_password()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $akun_model = new AkunModel();
        $data["user"] = $akun_model->tampil_data_edit(session('id_user'));
        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.akun.ganti-password', $data);

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.akun.ganti-password', $data);
        }

        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function ganti_password_update(Request $request)
    {
        $akun_model = new AkunModel();
        $id_user = session('id_user');
        $pass1 = $request->post("pass1");
        $pass2 = $request->post("pass2");
        $pass3 = $request->post("pass3");

        $dt = $akun_model->tampil_data_edit($id_user);
        if(count($dt) > 0) {
            foreach($dt as $d) {
                $password_sistem = $d->password;
            }
            if(!password_verify($pass1,$password_sistem)) {
                return redirect('akun/ganti_password_pass_old_error');
            } else if($pass2 != $pass3) {
                return redirect('akun/ganti_password_pass_not_same');
            } else {
                $pass3 = password_hash($pass3,PASSWORD_DEFAULT);
                $data = array("password"=>$pass3);
                $where = array("id"=>$id_user);
                $akun_model->update_data("users",$data,$where);
                return redirect('akun/ganti_password_success');
            }

        }

        return redirect('akun/ganti_password_success');

    }

    public function ganti_password_pass_old_error()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $akun_model = new AkunModel();
        $data["user"] = $akun_model->tampil_data_edit(session('id_user'));
        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.akun.ganti-password-pass-old-error', $data);

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.akun.ganti-password-pass-old-error', $data);
        }

        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function ganti_password_pass_not_same()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $akun_model = new AkunModel();
        $data["user"] = $akun_model->tampil_data_edit(session('id_user'));
        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.akun.ganti-password-pass-not-same', $data);

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.akun.ganti-password-pass-not-same', $data);
        }

        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function ganti_password_success()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $akun_model = new AkunModel();
        $data["user"] = $akun_model->tampil_data_edit(session('id_user'));
        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.akun.ganti-password-success', $data);

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.akun.ganti-password-success', $data);
        }

        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function tentang_software()
    {
        $html = '';

        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('superadmin.template.header');
            $html .= view('superadmin.template.menu');
            $html .= view('superadmin.akun.tentang-software');
            $html .= view('superadmin.template.footer');

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
            $html .= view('admin.akun.tentang-software');
            $html .= view('admin.template.footer');
        }

        return $html;
    }

    public function logout()
    {
        $login_model = new LoginModel();

        session()->invalidate();
        return redirect('login');
    }

    public function rekening()
    {
        $html = '';
        $bank_model = new BankModel();

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */

        $level = session('level');
        if($level == "Superadmin") {
            $html .= view('programmer.template.header');
            $html .= view('programmer.template.menu');

        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
        }
        $data['banks'] = $bank_model->tampil_data();
        $html .= view('admin.akun.rekening', $data);
        $html .= view('admin.template.footer');

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */

        return $html;
    }

    public function rekening_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $rekening_model = new RekeningModel();
        $d = $rekening_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->nama_bank);
            $sub_array[] = e($r->nama_rek);
            $sub_array[] = e($r->no_rek);
            $sub_array[] = '<img src="'. base_url($r->logo). '?'.rand(1,3000).'" height="40">';
            $sub_array[] = ($r->selected == 1) ? 'Digunakan' : '' ;
            if($r->selected == 1) {
                $sub_array[] = '
                <a class="btn btn-sm btn-warning item_edit" href="javascript:void(0)" title="Edit"
                    id_bank="'.e($r->id_bank).'" nama_rek="'.e($r->nama_rek).'" no_rek="'.e($r->no_rek).'" data="'.e($r->id_rekening).'" ><i class="fa fa-pencil"></i> Edit</a>';
            } else {
                $sub_array[] = '
                <a data-post href="'.base_url('/akun/rekening_pilih/'.$r->id_rekening).'" class="btn btn-sm btn-primary item_pilih">
                <i class="fa fa-check"></i> Gunakan Sebagai Invoice</a>
                <a class="btn btn-sm btn-warning item_edit" href="javascript:void(0)" title="Edit"
                     id_bank="'.e($r->id_bank).'" nama_rek="'.e($r->nama_rek).'" no_rek="'.e($r->no_rek).'" data="'.e($r->id_rekening).'" ><i class="fa fa-pencil"></i> Edit</a>
                <a href="javascript:;" class="btn btn-sm btn-danger item_hapus"  id_bank="'.e($r->id_bank).'"nama_rek="'.e($r->nama_rek).'" no_rek="'.e($r->no_rek).'" data="'.e($r->id_rekening).'">
                <i class="fa fa-trash"></i> Hapus</a>';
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
            "recordsTotal" 		=> $rekening_model->get_all_data(),
            "recordsFiltered" 	=> $rekening_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function rekening_simpan(Request $request)
    {
        $rekening_model = new RekeningModel();
        $id_bank = $request->post("id_bank");
        $nama = $request->post("nama");
        $no = $request->post("no");
        $selected = 0;
        $cari_rekening_digunakan = $rekening_model->rekening_search("selected",1);
        if(count($cari_rekening_digunakan) <= 0) {
            $selected = 1;
        }

        $data = array("id_bank"=>$id_bank,"nama_rek"=>$nama,"no_rek"=>$no,"selected"=>$selected);

        $rekening_model->simpan_data("rekening",$data);

        return redirect('akun/rekening');

    }

    public function rekening_pilih($id)
    {
        $rekening_model = new RekeningModel();

        DB::update("update rekening set selected='0'");

        $data = array("selected"=>1);
        $where = array("id_rekening"=>$id);
        $rekening_model->update_data("rekening",$data,$where);

        return redirect('akun/rekening');

    }

    public function rekening_update(Request $request)
    {
        $rekening_model = new RekeningModel();
        $id = $request->post("id_update");

        $id_bank = $request->post("id_bank_update");
        $nama = $request->post("nama_rek_update");
        $no = $request->post("no_rek_update");

        $data = array("id_bank"=>$id_bank,"nama_rek"=>$nama,"no_rek"=>$no);
        $where = array("id_rekening"=>$id);

        $rekening_model->update_data("rekening",$data,$where);

        return redirect('akun/rekening');

    }

    public function rekening_hapus(Request $request)
    {
        $id = $request->post("id");

        $where = array("id_rekening"=>$id);

        $rekening_model = new RekeningModel();
        $rekening_model->hapus_data("rekening",$where);

        //return redirect('data/rekening');

    }
}
