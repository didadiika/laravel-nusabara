
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="{{ asset('assets/foto/developer.jpg') }}" class="img-circle" alt="User Image">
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

        <li {!! (request()->segment(1) == "setting") ? "class='active treeview'" : "class='treeview'" !!}>
          <a href="#">
            <i class="fa fa-cog"></i>
            <span>Setting</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li {!! (request()->segment(1) == "setting"  && request()->segment(2) == "langganan") ? "class='active'" : "" !!}><a href="{{ base_url('setting/langganan') }}"><i class="fa {{ (request()->segment(1) == "setting"  && request()->segment(2) == "langganan") ? "fa-circle" : "fa-circle-o" }}"></i> Langganan</a></li>
            <li {!! (request()->segment(1) == "setting"  && request()->segment(2) == "setting-backup") ? "class='active'" : "" !!}><a href="{{ base_url('setting/setting-backup') }}"><i class="fa {{ (request()->segment(1) == "setting"  && request()->segment(2) == "setting-backup") ? "fa-circle" : "fa-circle-o" }}"></i> Setting Backup</a></li>
            <li {!! (request()->segment(1) == "setting"  && request()->segment(2) == "setting-maintenance") ? "class='active'" : "" !!}><a href="{{ base_url('setting/setting-maintenance') }}"><i class="fa {{ (request()->segment(1) == "setting"  && request()->segment(2) == "setting-maintenance") ? "fa-circle" : "fa-circle-o" }}"></i> Mode Perawatan</a></li>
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