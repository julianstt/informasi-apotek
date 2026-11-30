<?php
require('db.php');
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Ubah Transaksi Penjualan | Sistem Informasi Apotek</title>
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
    <a href="index2.html" class="logo">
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
                  Hi, <?php echo $_SESSION['username']; ?>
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
        <li class="treeview">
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
            <li><a href="pelanggan.php"><i class="fa fa-circle-o"></i> Data Pelanggan</a></li>
            <li><a href="user.php"><i class="fa fa-circle-o"></i> Data User</a></li>
          </ul>
        </li>
        <li class="treeview active">
          <a href="#">
            <i class="fa fa-money"></i>
            <span>Transaksi</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="penjualan.php"><i class="fa fa-circle-o"></i> Penjualan</a></li>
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
        Ubah Transaksi Penjualan
      </h1>
    </section>
    <section class="content">
    <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <form role="form" action="obatproses.php" method="post">
            <?php
            $link = mysqli_connect('localhost', 'root', '', 'informasi_apotek');
            $query = "SELECT * FROM tblpenjualan INNER JOIN tbluser USING (ID_User) INNER JOIN tblpelanggan USING (ID_Pelanggan) WHERE ID_Obat = '$_GET[ubah]'";
            $result = mysqli_query($link, $query);
            $user_data = mysqli_fetch_array($result);
            ?>
            <input type="hidden" name="ID_Transaksi" value="<?php echo $user_data['ID_Transaksi']; ?>">
              <div class="box-body">
                <div class="form-group">
                  <label>Nama Obat</label>
                  <input type="text" class="form-control" placeholder="Nama Obat" name="nama_obat" value="<?php echo $user_data['Nama_Obat']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <?php
                        mysql_connect("localhost","root","");  
                        mysql_select_db("informasi_apotek");  
                        $result = mysql_query("select * from tblkategori");
                        $jsArray = "var prdName = new Array();\n";
                        echo '<select name="id_kategori" class="form-control" onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
                        echo '<option disabled>Pilih Kategori</option>';
                        while ($row = mysql_fetch_array($result)) {
                          $selected = '';
                          if ($user_data['ID_Kategori'] == $row['id_kategori']) {
                            $selected = 'selected';
                          }
                            echo '<option value="' . $row['id_kategori'] . '" '.$selected.'>' . $row['kategori_obat'] . '</option>';
                                $jsArray .= "prdName['" . $row['id_kategori'] . "'] = '" . addslashes($row['kategori_obat']) . "';\n";
                        }
                        echo '</select>';
                    ?>
                </div>
                <div class="form-group">
                  <label>Harga Jual</label>
                  <input type="number" class="form-control" placeholder="Rp. " name="harga_jual" value="<?php echo $user_data['Harga_Jual']; ?>" required>
                </div>
                <div class="form-group">
                  <label>Harga Beli</label>
                  <input type="number" class="form-control" placeholder="Rp. " name="harga_beli" value="<?php echo $user_data['Harga_Beli']; ?>" required>
                </div>
                <div class="form-group">
                  <label>Stok</label>
                  <input type="text" class="form-control" placeholder="Nama Obat" name="stok" value="<?php echo $user_data['Stok']; ?>" required>
                </div>
                <div class="form-group">
                  <label>Tanggal Expired</label>
                  <input type="date" class="form-control" placeholder="Tanggal Expired" name="tgl_expired" value="<?php echo $user_data['Tgl_Expired']; ?>" required>
                </div>
              </div>

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Submit</button> <a class="btn btn-success" href="obat.php">Kembali</a> 
              </div>
            </form>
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
