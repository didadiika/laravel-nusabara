<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
class MaintenanceController extends Controller
{
    public function index()
    {
        $html = '';
        $maintenance_status = "Off";
        $m = DB::select("select * from app_settings");
        if(count($m) > 0) {
            foreach($m as $r) {
                $maintenance_status = $r->maintenance;
            }
        }

        if($maintenance_status == "Off") {
            session()->invalidate();
            return redirect('login');
        }

        $html .= view('pengunjung.maintenance');

        return $html;
    }
}
