<?php 
require('db.php');
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Data Pelanggan | Sistem Informasi Apotek</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="bower_components/morris.js/morris.css">
  <link rel="stylesheet" href="bower_components/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <a href="pelanggan.php" class="logo">
      <span class="logo-mini">Aptk</span>
      <span class="logo-lg"><i class="fa fa-medkit"></i> Informasi Apotek</span>
    </a>
    <nav class="navbar navbar-static-top">
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="dist/img/user2-160x160.jpg" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $_SESSION['username']; ?></span>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header">
                <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
                <p>
                  Hi, <?php echo $_SESSION['username']; ?>! 
                </p>
              </li>
              <li class="user-footer">
                <div class="pull-right">
                  <a href="logout.php" class="btn btn-default btn-flat">Log out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <aside class="main-sidebar">
    <section class="sidebar">
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
        <li>
          <a href="index.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
        <li class="treeview active">
          <a href="#">
            <i class="fa fa-laptop"></i>
            <span>Data Master</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="obat.php"><i class="fa fa-circle-o"></i> Data Obat</a></li>
            <li><a href="kategori.php"><i class="fa fa-circle-o"></i> Kategori Obat</a></li>
            <li><a href="supplier.php"><i class="fa fa-circle-o"></i> Data Supplier</a></li>
            <li class="active"><a href="pelanggan.php"><i class="fa fa-circle-o"></i> Data Pelanggan</a></li>
            <li><a href="user.php"><i class="fa fa-circle-o"></i> Data User</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-money"></i>
            <span>Transaksi</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="penjualan.php"><i class="fa fa-circle-o"></i> Penjualan</a></li>
            <li><a href="pembelian.php"><i class="fa fa-circle-o"></i> Pembelian</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-edit"></i> <span>Detail Transaksi</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="pages/forms/general.html"><i class="fa fa-circle-o"></i> Penjualan</a></li>
            <li><a href="pages/forms/advanced.html"><i class="fa fa-circle-o"></i> Pembelian</a></li>
          </ul>
        </li>
      </ul>
    </section>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>
        Data Pelanggan
      </h1>
    </section>
    <section class="content">
    <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
                <div class="input-group-btn">
                    <a class="btn btn-default" href="tambahpelanggan.php"><i class="fa fa-plus"></i> Tambah Data</a>
                  </div>
              <div class="box-tools">
              <form action="caripelanggan.php" method="get">
                <div class="input-group input-group-sm" style="width: 250px;">
                  <input type="text" name="cari_pelanggan" class="form-control pull-right" placeholder="Cari Pelanggan">

                  <div class="input-group-btn">
                    <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                  </div>
                </div>
              </form>
              </div>
            </div>
            <div class="box-body table-responsive no-padding">
              <table class="table table-hover">
              <?php
                $pelanggan = $_GET['cari_pelanggan'];
                $mysqli = mysqli_connect('localhost', 'root', '', 'informasi_apotek');
                $pilih = "select * from tblpelanggan where Nama_Pelanggan like '%$pelanggan%'";
                $result = mysqli_query($mysqli, $pilih) or die('Data tidak ditemukan!');
                $total = mysqli_num_rows($result);

                if($total > 0){
                    echo '<tr> <th>No</th> <th>Nama Pelanggan</th> <th>Alamat Pelanggan</th> <th>No HP</th> <th colspan="2">Action</th> </tr>';
                    $t = 1;
                    while($user_data = mysqli_fetch_array($result)){
                    ?>
                    <tr>
                    <td><?php echo $t ?></td>
                    <td><?php echo $user_data['Nama_Pelanggan']; ?></td>
                    <td><?php echo $user_data['Alamat_Pelanggan']; ?></td>
                    <td><?php echo $user_data['No_HP']; ?></td>
                    <td><a href="ubahpelanggan.php?ubah=<?php echo $user_data['ID_Pelanggan']; ?>"><i class="fa fa-pencil"></i> Ubah</a></td>
                    <td><a href="hapuspelanggan.php?hapus=<?php echo $user_data['ID_Pelanggan']; ?>"><i class="fa fa-trash"></i> Hapus</a></td>
                    <?php
                      $t++;
                    }
                } else{
                    echo '<center>Error!</center></br>';
                } if($user_data = 0) {
                    echo '<center>Belum ada data ditambahkan</center>';
                }
              ?>
              </table>
            </div>
          </div>
        </div>
    </section>
  </div>
  <footer class="main-footer">
    <strong>Copyright &copy; 2019 </strong> All rights reserved.
  </footer>
</div>
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/jquery-ui/jquery-ui.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/raphael/raphael.min.js"></script>
<script src="bower_components/morris.js/morris.min.js"></script>
<script src="bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<script src="plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
<script src="plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="bower_components/jquery-knob/dist/jquery.knob.min.js"></script>
<script src="bower_components/moment/min/moment.min.js"></script>
<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/pages/dashboard.js"></script>
<script src="dist/js/demo.js"></script>
</body>
</html>
