<?php

namespace App\Http\Controllers;

class HomeController extends Controller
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
}
