
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="{{ asset('assets/dist/img/kasir.jpg') }}" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Admin</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MENU UTAMA</li>
        <!--Menu Utama-->

        <li {!! (request()->segment(1) == "data") ? "class='active treeview'" : "class='treeview'" !!}>
          <a href="#">
            <i class="fa fa-navicon"></i>
            <span>Data</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li {!! (request()->segment(1) == "data"  && request()->segment(2) == "supplier") ? "class='active'" : "" !!}><a href="{{ base_url('data/supplier') }}"><i class="fa {{ (request()->segment(1) == "data"  && request()->segment(2) == "supplier") ? "fa-circle" : "fa-circle-o" }}"></i> Data Supplier</a></li>
            <li {!! (request()->segment(1) == "data"  && request()->segment(2) == "pelanggan") ? "class='active'" : "" !!}><a href="{{ base_url('data/pelanggan') }}"><i class="fa {{ (request()->segment(1) == "data"  && request()->segment(2) == "pelanggan") ? "fa-circle" : "fa-circle-o" }}"></i> Data Pelanggan</a></li>
            <li {!! (request()->segment(1) == "data"  && request()->segment(2) == "barang") ? "class='active'" : "" !!}><a href="{{ base_url('data/barang') }}"><i class="fa {{ (request()->segment(1) == "data"  && request()->segment(2) == "barang") ? "fa-circle" : "fa-circle-o" }}"></i> Data Barang</a></li>
            <li {!! (request()->segment(1) == "data"  && request()->segment(2) == "kategori-biaya") ? "class='active'" : "" !!}><a href="{{ base_url('data/kategori-biaya') }}"><i class="fa {{ (request()->segment(1) == "data"  && request()->segment(2) == "kategori-biaya") ? "fa-circle" : "fa-circle-o" }}"></i> Data Kategori Biaya</a></li>
          </ul>
        </li>

        <li {!! (request()->segment(1) == "transaksi") ? "class='active treeview'" : "class='treeview'" !!}>
          <a href="#">
            <i class="fa fa-refresh"></i>
            <span>Transaksi</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li {!! (request()->segment(1) == "transaksi"  && request()->segment(2) == "pembelian") ? "class='active'" : "" !!}><a href="{{ base_url('transaksi/pembelian') }}"><i class="fa {{ (request()->segment(1) == "transaksi"  && request()->segment(2) == "pembelian") ? "fa-circle" : "fa-circle-o" }}"></i> Pembelian</a></li>
            <li {!! (request()->segment(1) == "transaksi" && request()->segment(2) == "penjualan") ? "class='active'" : "" !!}><a href="{{ base_url('transaksi/penjualan') }}"><i class="fa {{ (request()->segment(1) == "transaksi"  && request()->segment(2) == "penjualan") ? "fa-circle" : "fa-circle-o" }}"></i> Penjualan (Kirim Pabrik)</a></li>
          </ul>
        </li>

        <li {!! (request()->segment(1) == "laporan") ? "class='active treeview'" : "class='treeview'" !!}>
          <a href="#">
            <i class="fa fa-file-text-o"></i>
            <span>Laporan</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li {!! (request()->segment(1) == "laporan" && request()->segment(2) == "laporan-penjualan") ? "class='active'" : "" !!}><a href="{{ base_url('laporan/laporan-penjualan') }}"><i class="fa {{ (request()->segment(1) == "laporan"  && request()->segment(2) == "laporan-penjualan") ? "fa-circle" : "fa-circle-o" }}"></i> Laporan Penjualan</a></li>
            <li {!! (request()->segment(1) == "laporan" && request()->segment(2) == "laporan-piutang") ? "class='active'" : "" !!}><a href="{{ base_url('laporan/laporan-piutang') }}"><i class="fa {{ (request()->segment(1) == "laporan"  && request()->segment(2) == "laporan-piutang") ? "fa-circle" : "fa-circle-o" }}"></i> Laporan Piutang Pabrik</a></li>
            <li {!! (request()->segment(1) == "laporan" && request()->segment(2) == "laporan-pembelian") ? "class='active'" : "" !!}><a href="{{ base_url('laporan/laporan-pembelian') }}"><i class="fa {{ (request()->segment(1) == "laporan"  && request()->segment(2) == "laporan-pembelian") ? "fa-circle" : "fa-circle-o" }}"></i> Laporan Pembelian</a></li>
          </ul>
        </li>
        
        <li {!! (request()->segment(1) == "akun") ? "class='active treeview'" : "class='treeview'" !!}>
          <a href="#">
            <i class="fa fa-user"></i>
            <span>Akun</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <!-- <li {!! (request()->segment(1) == "akun" && request()->segment(2) == "rekening") ? "class='active'" : "" !!}><a href="{{ base_url('akun/rekening') }}"><i class="fa {{ (request()->segment(1) == "akun"  && request()->segment(2) == "rekening") ? "fa-circle" : "fa-circle-o" }}"></i> Rekening Bank</a></li> -->
            <li {!! (request()->segment(1) == "akun" && request()->segment(2) == "ganti-password") ? "class='active'" : "" !!}><a href="{{ base_url('akun/ganti-password') }}"><i class="fa {{ (request()->segment(1) == "akun"  && request()->segment(2) == "ganti-password") ? "fa-circle" : "fa-circle-o" }}"></i> Ganti Password</a></li>
            <li {!! (request()->segment(1) == "akun" && request()->segment(2) == "tentang-software") ? "class='active'" : "" !!}><a href="{{ base_url('akun/tentang-software') }}"><i class="fa {{ (request()->segment(1) == "akun"  && request()->segment(2) == "tentang-software") ? "fa-circle" : "fa-circle-o" }}"></i> Tentang Software</a></li>
            <li {!! (request()->segment(1) == "akun" && request()->segment(2) == "logout") ? "class='active'" : "" !!}><a href="{{ base_url('akun/logout') }}"><i class="fa {{ (request()->segment(1) == "akun"  && request()->segment(2) == "logout") ? "fa-circle" : "fa-circle-o" }}"></i> Logout</a></li>
          </ul>
        </li>
        <!--Menu Utama-->
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">