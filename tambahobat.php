<?php
require('db.php');
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add Medicine Data | Pharmacy Information</title>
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
  <script type="text/javascript" src="jquery.js"></script>
    <script type="text/javascript" src="chosen.jquery.min.js"></script>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <a href="index2.html" class="logo">
      <span class="logo-mini">Aptk</span>
      <span class="logo-lg"><i class="fa fa-medkit"></i> Pharmacy</span>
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
                  <a href="logout.php" class="btn btn-default btn-flat"><i class="fa fa-sign-out"></i> Log out</a>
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
            <li><a href="kategori.php"><i class="fa fa-circle-o"></i> Category</a></li>
            <li class="active"><a href="obat.php"><i class="fa fa-circle-o"></i> Medicine Data</a></li>
            <li><a href="supplier.php"><i class="fa fa-circle-o"></i> Supplier Data</a></li>
            <li><a href="pelanggan.php"><i class="fa fa-circle-o"></i> Customer Data</a></li>
            <li><a href="user.php"><i class="fa fa-circle-o"></i> User Data</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-money"></i>
            <span>Transaction</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="penjualan.php"><i class="fa fa-circle-o"></i> Sale</a></li>
            <li><a href="pembelian.php"><i class="fa fa-circle-o"></i> Buy</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-edit"></i> <span>Detail Transaction</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="detailpenjualan.php"><i class="fa fa-circle-o"></i> Sale</a></li>
            <li><a href="detailpembelian.php"><i class="fa fa-circle-o"></i> Pembelian</a></li>
          </ul>
        </li>
      </ul>
    </section>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>
        Add Medicine
      </h1>
    </section>
    <section class="content">
    <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <form role="form" action="simpanobat.php" method="post">
              <div class="box-body">
                <div class="form-group">
                  <label>Name</label>
                  <input type="text" class="form-control" placeholder="Name" name="nama_obat" required>
                </div>
                <div class="form-group">
                <label>Category</label>
                <?php
                  mysql_connect("localhost","root","");  
                  mysql_select_db("informasi_apotek");  
                  $result = mysql_query("select * from tblkategori");
                  $jsArray = "var prdName = new Array();\n";
                  echo '<select name="id_kategori" class="form-control" 
                  onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
                  echo '<option selected disabled>Choose Category</option>';
                  while ($row = mysql_fetch_array($result)) {
                  echo '<option value="' . $row['id_kategori'] . '">' . $row['kategori_obat'] . '</option>';
                  $jsArray .= "prdName['" . $row['id_kategori'] . "'] = '" . addslashes($row['kategori_obat']) . "';\n";
                  }
                  echo '</select>';
                ?>
                  </div>
                <div class="form-group">
                  <label>Sale Price</label>
                  <input type="number" class="form-control" placeholder="Rp. " name="harga_jual" required>
                </div>
                <div class="form-group">
                  <label>Buy Price</label>
                  <input type="number" class="form-control" placeholder="Rp. " name="harga_beli" required>
                </div>
                <div class="form-group">
                  <label>Stock</label>
                  <input type="number" class="form-control" placeholder="Stock" name="stok" required>
                </div>
                <div class="form-group">
                  <label>Expired date</label>
                  <input type="date" class="form-control" placeholder="Expired Date" name="tgl_expired" required>
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
              <a class="btn btn-primary" href="obat.php"><i class="fa fa-toggle-left"></i> Back</a> <button type="submit" class="btn btn-success">Submit</button>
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
