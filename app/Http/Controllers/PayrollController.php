<?php

namespace App\Http\Controllers;

use App\Models\GajiModel;
use App\Models\JabatanModel;
use App\Models\KodeAuto;
use App\Models\PegawaiModel;
use App\Models\SlipgajiModel;
use Illuminate\Http\Request;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\ImagickEscposImage;#Butuh Ekstensi Imagick
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class PayrollController extends Controller
{
    public function index()
    {
        $html = '';

        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */
        $level = session('level');
        if($level == "Programmer") {
            $html .= view('programmer.template.header');
            $html .= view('programmer.template.menu');

        } else if($level == "Owner") {
            $html .= view('owner.template.header');
            $html .= view('owner.template.menu');
        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
        }
        $html .= view('admin.beranda');
        $html .= view('admin.template.footer');
        /*
        *	Menampilkan view master template dan halaman beranda
        *
        */

        return $html;
    }

    public function bayar()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $jabatan_model = new JabatanModel();

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Programmer") {
            $html .= view('programmer.template.header');
            $html .= view('programmer.template.menu');

        } else if($level == "Owner") {
            $html .= view('owner.template.header');
            $html .= view('owner.template.menu');
        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
        }
        $html .= view('admin.bayar-gaji');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function slip_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $slipgaji_model = new SlipgajiModel();
        $kain = $slipgaji_model->make_datatables();
        $data = array();
        $start = $request->post("start", 0);
        $no = $start + 1;
        foreach($kain as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->no_slip);
            $sub_array[] = $r->tahun." - ".$r->bulan;
            $sub_array[] = e($r->minggu_ke);
            $sub_array[] = e($r->nama_pegawai);
            $sub_array[] = uang($r->total);

            if($r->status == "Proses") {
                $sub_array[] = '<span class="badge btn-warning">Proses</span>';
                $sub_array[] = '<a class="btn btn-xs btn-warning" href="'. base_url('bayar-gaji/input/'.enkripsi_url()->encode($r->id_gaji_slip)).'" title="Edit">Edit</a>
            <a href="javascript:;" class="btn btn-xs btn-danger item_hapus" data="'.enkripsi_url()->encode($r->id_gaji_slip).'"
            tahun="'.e($r->tahun).'" bulan="'.e($r->bulan).'" minggu="'.e($r->minggu_ke).'">Hapus</a>';
            } else if($r->status == "Simpan") {
                $sub_array[] = '<span class="badge btn-success">Simpan</span>';
                $sub_array[] = '<a class="btn btn-xs btn-warning" href="'. base_url('bayar-gaji/input/'.enkripsi_url()->encode($r->id_gaji_slip)).'" title="Edit">Edit</a>
                <a href="javascript:;" class="btn btn-xs btn-info item_selesai" data-selesai="'.enkripsi_url()->encode($r->id_gaji_slip).'"
                tahun="'.e($r->tahun).'" bulan="'.e($r->bulan).'" minggu="'.e($r->minggu_ke).'">Selesai</a>
                <a href="javascript:;" class="btn btn-xs btn-danger item_hapus" data="'.enkripsi_url()->encode($r->id_gaji_slip).'"
            tahun="'.e($r->tahun).'" bulan="'.e($r->bulan).'" minggu="'.e($r->minggu_ke).'">Hapus</a>';
            } else {
                $link_cetak_struk = base_url('bayar-gaji/struk/'.enkripsi_url()->encode($r->id_gaji_slip));#dimatikan untuk hosting tdk support printer local
                $sub_array[] = '<span class="badge btn-primary">Selesai</span>';
                $sub_array[] = '<a class="btn btn-xs btn-success" target="_blank" href="'. base_url('bayar-gaji/cetak/'.enkripsi_url()->encode($r->id_gaji_slip)).'" title="Cetak">Cetak</a>
                <a class="btn btn-xs btn-primary" target="_blank" href="'.$link_cetak_struk.'" title="Cetak">Struk</a>

            <a href="javascript:;" class="btn btn-xs btn-danger item_hapus" data="'.enkripsi_url()->encode($r->id_gaji_slip).'"
            tahun="'.e($r->tahun).'" bulan="'.e($r->bulan).'" minggu="'.e($r->minggu_ke).'">Hapus</a>';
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
            "recordsTotal" 		=> $slipgaji_model->get_all_data(),
            "recordsFiltered" 	=> $slipgaji_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function pegawai_detail_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $id = $request->post("id");
        $pegawai_model = new PegawaiModel();
        $pegawai = $pegawai_model->tampil_data_edit($id);
        if(count($pegawai) > 0) {
            foreach($pegawai as $r) {
                $jabatan = $r->jabatan;
                $alamat = $r->alamat;
            }
            $output = array("jabatan"=>$jabatan,"alamat"=>$alamat);

        } else {
            $output = array("jabatan"=>"","alamat"=>"");
        }
        return json_encode($output);

    }

    public function pegawai_cek_slip_ganda(Request $request)
    {
        #Mengambil data kain secara serverside#
        $id = $request->post("id");
        $tahun = $request->post("tahun");
        $bulan = $request->post("bulan");
        $minggu = $request->post("minggu");

        $slipgaji_model = new SlipgajiModel();
        $slip = $slipgaji_model->cek_slip_ganda($id,$tahun,$bulan,$minggu);
        return count($slip);

    }

    public function bayar_input(Request $request)
    {
        $html = '';

        #Menampilkan halaman suplier dan mem passing variabel data#
        $level = session('level');
        if($level == "Programmer") {
            $html .= view('programmer.template.header');
            $html .= view('programmer.template.menu');

        } else if($level == "Owner") {
            $html .= view('owner.template.header');
            $html .= view('owner.template.menu');
        } else if($level == "Admin") {
            $html .= view('admin.template.header');
            $html .= view('admin.template.menu');
        }

        if(enkripsi_url()->decode($request->segment(3))) {
            $id = enkripsi_url()->decode($request->segment(3));
            $slipgaji_model = new SlipgajiModel();
            $data["slip"] = $slipgaji_model->tampil_data_edit($id);

            $gaji_model = new GajiModel();
            $data["gaji"] = $gaji_model->tampil_semua_gaji();

            $data["list"] = $slipgaji_model->tampil_list_gaji_slip($id);
            $html .= view('admin.bayar-gaji-inputing', $data);
        } else {

            $pegawai_model = new PegawaiModel();
            $data["pegawai"] = $pegawai_model->tampil_pegawai();
            $html .= view('admin.bayar-gaji-input', $data);
        }
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function bayar_buat(Request $request)
    {

        $tanggal = tgl_pecah($request->post("tanggal"));
        $tahun = $request->post("tahun");
        $bulan = $request->post("bulan");
        $minggu = $request->post("minggu_ke");
        $id_pegawai = $request->post("id_pegawai");
        $keterangan = $request->post("keterangan");
        $id = id_primary();
        $data = array("id_gaji_slip"=>$id,"id_pegawai"=>$id_pegawai,"tanggal"=>$tanggal,"tahun"=>$tahun,"bulan"=>$bulan,"minggu_ke"=>$minggu,
            "keterangan"=>$keterangan,"status"=>"Proses");

        $slipgaji_model = new SlipgajiModel();
        $slipgaji_model->simpan_data("gaji_slip",$data);

        return redirect('bayar-gaji/input/'.enkripsi_url()->encode($id));

    }

    public function bayar_hapus(Request $request)
    {
        $id = enkripsi_url()->decode($request->post('id_hapus'));

        $data = array("deleted_at"=>date("Y-m-d H:i:s"));
        $where = array("id_gaji_slip"=>$id);

        $slipgaji_model = new SlipgajiModel();
        $slipgaji_model->update_data("gaji_slip",$data,$where);

        return redirect('bayar-gaji');

    }

    public function bayar_simpan(Request $request)
    {
        $id = enkripsi_url()->decode($request->post("id"));
        $kode_auto = new KodeAuto();
        $no_slip = $kode_auto->kd_angka_inisial("gaji_slip","no_slip",date("ymd"));

        $data = array("no_slip"=>$no_slip,"status"=>"Simpan","updated_at"=>date("Y-m-d H:i:s"));
        $where = array("id_gaji_slip"=>$id);
        $slipgaji_model = new SlipgajiModel();
        $slipgaji_model->update_data("gaji_slip",$data,$where);

        return redirect('bayar-gaji');

    }

    public function tampil_gaji_harian_pegawai(Request $request)
    {
        $html = '';
        $id_pegawai = $request->post("id_pegawai");

        $gaji_model = new GajiModel();
        $g = $gaji_model->tampil_gaji_harian_jabatan($id_pegawai);
        if(count($g) > 0) {
            foreach($g as $r) {
                $html .= uang($r->nominal);
            }
        } else {
            $html .= 0;
        }

        return $html;

    }

    public function bayar_tambah(Request $request)
    {
        $id_dgs = id_primary();
        $id_gaji_slip = $request->post("id_gaji_slip");
        $id_gaji = $request->post("id_gaji");
        $jumlah = $request->post("jumlah");
        $gaji = uangPecah($request->post("gaji"));
        $sub_total = $gaji * $jumlah;

        $data = array("id_dgs"=>$id_dgs,"id_gaji_slip"=>$id_gaji_slip,"id_gaji"=>$id_gaji,"gaji_satuan"=>$gaji,"qty"=>$jumlah,"sub_total"=>$sub_total);
        $slipgaji_model = new SlipgajiModel();
        $slipgaji_model->simpan_data("detail_gaji_slip",$data);

        #update total
        $t = $slipgaji_model->cari_total("detail_gaji_slip",$id_gaji_slip);
        if(count($t) > 0) {
            foreach($t as $h) {
                $total = $h->total;
            }
        } else {
            $total = 0;
        }
        $data = array("total"=>$total);
        $where = array("id_gaji_slip"=>$id_gaji_slip);
        $slipgaji_model->update_data("gaji_slip",$data,$where);
        return redirect('bayar-gaji/input/'.enkripsi_url()->encode($id_gaji_slip));

    }

    public function bayar_list_hapus(Request $request)
    {
        $id = $request->segment(3);

        $where = array("id_dgs"=>$id);

        $slipgaji_model = new SlipgajiModel();
        $slipgaji_model->hapus_data("detail_gaji_slip",$where);

        #update total
        $id_gaji_slip = $request->segment(4);
        $t = $slipgaji_model->cari_total("detail_gaji_slip",$id_gaji_slip);
        if(count($t) > 0) {
            foreach($t as $h) {
                $total = $h->total;
            }
        } else {
            $total = 0;
        }
        $data = array("total"=>$total);
        $where = array("id_gaji_slip"=>$id_gaji_slip);
        $slipgaji_model->update_data("gaji_slip",$data,$where);

        return redirect('bayar-gaji/input/'.enkripsi_url()->encode($id_gaji_slip));

    }

    public function bayar_selesai(Request $request)
    {
        $id = enkripsi_url()->decode($request->post('id_selesai'));

        $data = array("status"=>"Selesai");
        $where = array("id_gaji_slip"=>$id);

        $slipgaji_model = new SlipgajiModel();
        $slipgaji_model->update_data("gaji_slip",$data,$where);

        return redirect('bayar-gaji');

    }

    public function bayar_cetak(Request $request)
    {
        $html = '';
        $id = enkripsi_url()->decode($request->segment(3));
        $slipgaji_model = new SlipgajiModel();

        $data["slip"] = $slipgaji_model->tampil_data_edit($id);
        $data["list"] = $slipgaji_model->tampil_list_gaji_slip($id);
        $html .= view('admin.bayar-gaji-cetak', $data);

        return $html;
    }

    public function bayar_struk(Request $request)
    {
        $id = enkripsi_url()->decode($request->segment(3));
        $slipgaji_model = new SlipgajiModel();
        $slip = $slipgaji_model->tampil_data_edit($id);
        $list = $slipgaji_model->tampil_list_gaji_slip($id);

        $html = '';
        $connector = new WindowsPrintConnector("Kasir USB");
        $printer = new Printer($connector);
        $printer -> feedReverse();
        try {
            foreach($slip as $sl) {
                $printer -> setJustification(Printer::JUSTIFY_CENTER);
                if(file_exists(public_path('assets/foto/logo-kecil.png'))) {
                    $printer->bitImage(EscposImage::load(public_path('assets/foto/logo-kecil.png')));
                }
                /* Name of shop */
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
                $printer->text("Arfa Karya Mandiri.\n");
                $printer->selectPrintMode();
                $printer->text("Nalumsari, Kab. Jepara.\n");
                $printer->text(date('d-m-Y')."\n");
                /* Barcode Default look */
                $printer -> setBarcodeHeight(48);
                $printer->setBarcodeTextPosition(Printer::BARCODE_TEXT_BELOW);
                $printer->barcode($sl->no_slip, Printer::BARCODE_CODE39);

                /* Title of receipt */
                $printer->setEmphasis(true);
                $printer->text("SLIP GAJI\n");
                $printer->setEmphasis(false);

                /* Items */
                $total = array();
                foreach($list as $l) {
                    $printer -> setJustification(Printer::JUSTIFY_LEFT);
                    $printer -> text($l->nama_gaji."\n");
                    $printer -> setJustification(Printer::JUSTIFY_RIGHT);
                    $printer -> text($l->qty." x ".uang($l->gaji_satuan)." \n");
                    $total[] = $l->qty * $l->gaji_satuan;
                }

                /* Footer */
                /* bagian footer */
                $total = uang(array_sum($total));
                $panjang_total = strlen($total);
                $tunai = $total;
                $panjang_tunai = strlen($tunai);

                $printer -> setJustification(Printer::JUSTIFY_CENTER);
                $printer -> text("------------------------------------------------\n");
                $printer -> setJustification(Printer::JUSTIFY_RIGHT);
                $printer -> text("TOTAL GAJI : ".$total." \n");
                $printer -> text("PPH 21 : ".str_repeat(' ', $panjang_total)." \n");
                $printer -> text("TUNAI : ".str_repeat(' ', $panjang_tunai)." \n");
                $printer -> text("KEMBALI : ".str_repeat(' ', $panjang_total)." \n");
                $printer -> setJustification(Printer::JUSTIFY_CENTER);
                $printer -> text("-----------------------------------------------\n");
                $printer -> text("TERIMA KASIH \n");

                $printer -> setJustification(Printer::JUSTIFY_LEFT);
                if(file_exists(public_path('assets/foto/ig-custom.png'))) {
                    $printer->bitImage(EscposImage::load(public_path('assets/foto/ig-custom.png')));
                }
                $printer->feed();

                /* Cut the receipt and open the cash drawer */
                $printer->cut();
                $printer->pulse();
            }

        } catch (\Exception $e) {
            $html .= $e->getMessage();
        } finally {
            $printer->close();
        }

        $html .= "<script>window.close();</script>";

        return $html;
    }
}
