<?php

namespace App\Http\Controllers;

use App\Models\LoginModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function index(Request $request)
    {
        $html = '';
        $maintenance_status = "Off";
        $m = DB::select("select * from app_settings");
        if(count($m) > 0) {
            foreach($m as $r) {
                $maintenance_status = $r->maintenance;
            }
        }

        if($maintenance_status == "On") {
            session()->invalidate();
            return redirect('maintenance');
        }

        $cek_login = session('authenticated');
        if ($cek_login == true) {
            return redirect('home');
        } else {

            $data = array("masa_berlaku"=>$request->attributes->get("masa_berlaku"));
            $html .= view('pengunjung.login', $data);
        }

        return $html;
    }

    public function login_super()
    {
        $html = '';
        $cek_login = session('authenticated');
        if ($cek_login == true) {
            return redirect('home');
        } else {
            $html .= view('pengunjung.login-super');
        }

        return $html;
    }

    public function aksi_login(Request $request)
    {
        $username = $request->post('username');
        $password = $request->post('password');

        $login_model = new LoginModel();
        $data_login = $login_model->cek_login("users",$username);
        if(empty($data_login)) {
            // Buat session flashdata
            session()->flash('message', 'Username tidak ditemukan');

            // Redirect ke halaman login
            return redirect('login');
        } else {
            if(password_verify($password,$data_login->password)) {

                $session = array(
                    'authenticated'=>true, // Buat session authenticated dengan value true
                    'id_user'=>$data_login->id,
                    'username'=>$data_login->username,  // Buat session username
                    'level'=>$data_login->level // Buat session authenticated
                );

                session()->put($session);
                return redirect('home');
            } else {
                session()->flash('message', 'Password salah!');
                return redirect('login');
            }
        }

    }
}
