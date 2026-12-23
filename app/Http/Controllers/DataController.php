<?php

namespace App\Http\Controllers;

use App\Models\CustomersModel;
use App\Models\KategoriBiayaModel;
use App\Models\ProductsModel;
use App\Models\SuppliersModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataController extends Controller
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

    public function supplier()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $suppliers_model = new SuppliersModel();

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
        $html .= view('admin.data.suppliers');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function supplier_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $suppliers_model = new SuppliersModel();
        $d = $suppliers_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->supplier_name);
            $sub_array[] = '
            <a class="btn btn-sm btn-warning item_edit" href="javascript:void(0)" title="Edit"
                nama="'.e($r->supplier_name).'" data="'.e($r->id).'" ><i class="fa fa-pencil"></i> Edit</a>
            <a href="javascript:;" class="btn btn-sm btn-danger item_hapus" nama="'.e($r->supplier_name).'" data="'.e($r->id).'">
            <i class="fa fa-trash"></i> Hapus</a>';
            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $suppliers_model->get_all_data(),
            "recordsFiltered" 	=> $suppliers_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function supplier_simpan(Request $request)
    {
        $nama = $request->post("nama");

        $id = id_primary();
        $data = array("id"=>$id,"supplier_name"=>$nama);
        $suppliers_model = new SuppliersModel();
        $suppliers_model->simpan_data("suppliers",$data);

        return redirect('data/supplier');

    }

    public function supplier_update(Request $request)
    {
        $suppliers_model = new SuppliersModel();
        $id = $request->post("id_update");

        $nama = $request->post("nama_update");

        $data = array("supplier_name"=>$nama);
        $where = array("id"=>$id);

        $suppliers_model->update_data("suppliers",$data,$where);

        return redirect('data/supplier');

    }

    public function supplier_hapus(Request $request)
    {
        $id = $request->post("id");

        $data = array("deleted_at"=>date("Y-m-d H:i:s"));
        $where = array("id"=>$id);

        $suppliers_model = new SuppliersModel();
        $suppliers_model->update_data("suppliers",$data,$where);

        return redirect('data/supplier');

    }

    public function pelanggan()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $customers_model = new CustomersModel();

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
        $html .= view('admin.data.pelanggan');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function pelanggan_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $customers_model = new CustomersModel();
        $d = $customers_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->customer_name);
            $sub_array[] = e($r->address);
            $sub_array[] = e($r->phone);
            $sub_array[] = '
            <a class="btn btn-sm btn-warning item_edit" href="javascript:void(0)" title="Edit"
                nama="'.e($r->customer_name).'" alamat="'.e($r->address).'" telepon="'.e($r->phone).'" data="'.e($r->id).'" ><i class="fa fa-pencil"></i> Edit</a>
            <a href="javascript:;" class="btn btn-sm btn-danger item_hapus" nama="'.e($r->customer_name).'"  data="'.e($r->id).'">
            <i class="fa fa-trash"></i> Hapus</a>';
            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $customers_model->get_all_data(),
            "recordsFiltered" 	=> $customers_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function pelanggan_simpan(Request $request)
    {
        $nama = $request->post("nama");
        $alamat = $request->post("alamat");
        $telepon = $request->post("telepon");

        $id = id_primary();
        $data = array("id"=>$id,"customer_name"=>$nama,"address"=>$alamat,"phone"=>$telepon);
        $customers_model = new CustomersModel();
        $customers_model->simpan_data("customers",$data);

        return redirect('data/pelanggan');

    }

    public function pelanggan_update(Request $request)
    {
        $customers_model = new CustomersModel();
        $id = $request->post("id_update");

        $nama = $request->post("nama_update");
        $alamat = $request->post("alamat_update");
        $telepon = $request->post("telepon_update");

        $data = array("customer_name"=>$nama,"address"=>$alamat,"phone"=>$telepon);
        $where = array("id"=>$id);

        $customers_model->update_data("customers",$data,$where);

        return redirect('data/pelanggan');

    }

    public function pelanggan_hapus(Request $request)
    {
        $id = $request->post("id");

        $data = array("deleted_at"=>date("Y-m-d H:i:s"));
        $where = array("id"=>$id);

        $customers_model = new CustomersModel();
        $customers_model->update_data("customers",$data,$where);

        return redirect('data/pelanggan');

    }

    public function barang()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $products_model = new ProductsModel();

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
        $html .= view('admin.data.barang');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function barang_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $products_model = new ProductsModel();
        $d = $products_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {

            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->product_name);
            $sub_array[] = e($r->unit);
            $sub_array[] = '
            <a class="btn btn-sm btn-warning item_edit" href="javascript:void(0)" title="Edit"
                nama="'.e($r->product_name).'" satuan="'.e($r->unit).'" data="'.e($r->id).'" ><i class="fa fa-pencil"></i> Edit</a>
            <a href="javascript:;" class="btn btn-sm btn-danger item_hapus" nama="'.e($r->product_name).'"  data="'.e($r->id).'">
            <i class="fa fa-trash"></i> Hapus</a>';
            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $products_model->get_all_data(),
            "recordsFiltered" 	=> $products_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function barang_simpan(Request $request)
    {
        $nama = $request->post("nama");
        $satuan = $request->post("satuan");

        $id = id_primary();
        $data = array("id"=>$id,"product_name"=>$nama,"unit"=>$satuan);
        $products_model = new ProductsModel();
        $products_model->simpan_data("products",$data);

        return redirect('data/barang');

    }

    public function barang_update(Request $request)
    {
        $products_model = new ProductsModel();
        $id = $request->post("id_update");

        $nama = $request->post("nama_update");
        $satuan = $request->post("satuan_update");

        $data = array("product_name"=>$nama,"unit"=>$satuan);
        $where = array("id"=>$id);

        $products_model->update_data("products",$data,$where);

        return redirect('data/barang');

    }

    public function barang_hapus(Request $request)
    {
        $id = $request->post("id");

        $data = array("deleted_at"=>date("Y-m-d H:i:s"));
        $where = array("id"=>$id);

        $products_model = new ProductsModel();
        $products_model->update_data("products",$data,$where);

        return redirect('data/barang');

    }

    public function barang_cetak_absensi()
    {
        $html = '';
        $data["barang"] = DB::select("select * from barang where deleted_at is null order by nama_barang asc");
        $html .= view('admin.data.barang-absensi-cetak', $data);

        return $html;
    }

    public function kategori_biaya()
    {
        $html = '';

        #Mengambil data toko di tabel suplier dan memasukkan ke variabel data#
        $suppliers_model = new SuppliersModel();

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
        $html .= view('admin.data.kategori-biaya');
        $html .= view('admin.template.footer');
        #Menampilkan halaman suplier dan mem passing variabel data#

        return $html;
    }

    public function kategori_biaya_tampil(Request $request)
    {
        #Mengambil data kain secara serverside#
        $kategori_biaya_model = new KategoriBiayaModel();
        $d = $kategori_biaya_model->make_datatables();
        $data = array();
        $start = $request->query("start", 0);
        $no = $start + 1;
        foreach($d as $r) {
            $required = ($r->is_required == true) ? 'Ya' : 'Tidak';
            $sub_array = array();
            $sub_array[] = $no++;
            $sub_array[] = e($r->cost_name);
            $sub_array[] = $required;
            $sub_array[] = '
            <a class="btn btn-sm btn-warning item_edit" href="javascript:void(0)" title="Edit"
                nama="'.e($r->cost_name).'" is_required="'.e($r->is_required).'" data="'.e($r->id).'" ><i class="fa fa-pencil"></i> Edit</a>
            <a href="javascript:;" class="btn btn-sm btn-danger item_hapus" nama="'.e($r->cost_name).'" data="'.e($r->id).'">
            <i class="fa fa-trash"></i> Hapus</a>';
            $data[] = $sub_array;
        }
        #Mengambil data kategori di tabel kategori dan memasukkan ke variabel data#
        $draw = "";
        if($request->post("draw") !== null) {
            $draw = $request->post("draw");
        }

        $output = array(
            "draw" 				=> intval($draw),
            "recordsTotal" 		=> $kategori_biaya_model->get_all_data(),
            "recordsFiltered" 	=> $kategori_biaya_model->get_filtered_data(),
            "data"				=> $data

        );

        return json_encode($output);
    }

    public function kategori_biaya_simpan(Request $request)
    {
        $nama = $request->post("nama");
        $is_required = $request->post("is_required");

        $id = id_primary();
        $data = array("id"=>$id,"cost_name"=>$nama,"is_required"=>$is_required);
        $kategori_biaya_model = new KategoriBiayaModel();
        $kategori_biaya_model->simpan_data("cost_types",$data);

        return redirect('data/kategori-biaya');

    }

    public function kategori_biaya_update(Request $request)
    {
        $kategori_biaya_model = new KategoriBiayaModel();
        $id = $request->post("id_update");

        $nama = $request->post("nama_update");
        $is_required = $request->post("is_required_update");

        $data = array("cost_name"=>$nama,"is_required"=>$is_required);
        $where = array("id"=>$id);

        $kategori_biaya_model->update_data("cost_types",$data,$where);

        return redirect('data/supplier');

    }

    public function kategori_biaya_hapus(Request $request)
    {
        $id = $request->post("id");

        $data = array("deleted_at"=>date("Y-m-d H:i:s"));
        $where = array("id"=>$id);

        $kategori_biaya_model = new KategoriBiayaModel();
        $kategori_biaya_model->update_data("cost_types",$data,$where);

        return redirect('data/supplier');

    }

    public function barang_cari(Request $request)
    {
        $cari = trim($request->query("cari"));
        $page = $request->query("page");#Untuk Pagination
        $batas = $request->query("batas");
        $offset = ($page - 1) * $batas;
        if(!empty($cari)) {
            $query = DB::select("select * from products where
            deleted_at is null and
            product_name like ? order by product_name asc
            limit ?,?
            ", ["%$cari%", (int) $offset, (int) $batas]);

            $count_filtered = count($query);
            $count_all = count(DB::select("select * from products where
            deleted_at is null and
            product_name like ? order by product_name asc
            ", ["%$cari%"]));

            if(count($query) > 0) {
                $list = array();
                foreach($query as $row) {
                    $list[] = array("id"=>$row->id, "text"=>$row->product_name);

                }
                $hasil = array("products" => $list,
                    "count_filtered" => $count_all
                );
                return json_encode($hasil);
            } else {
                return "Tidak Ketemu";
            }

        } else {
            return "Tidak Valid";
        }
    }
}
