<?php 
require('db.php');
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Supplier Data | Pharmacy Information</title>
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
    <a href="#" class="logo">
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
            <i class="fa fa-home"></i> <span>Home</span>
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
            <li><a href="obat.php"><i class="fa fa-circle-o"></i> Medicine Data</a></li>
            <li class="active"><a href="supplier.php"><i class="fa fa-circle-o"></i> Supplier Data</a></li>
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
            <i class="fa fa-file-text-o"></i> <span>Report</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="lap_duek.php"><i class="fa fa-circle-o"></i> Monthly</a></li>
          </ul>
        </li>
      </ul>
    </section>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>
        Data Supplier
      </h1>
    </section>
    <section class="content">
    <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
                <a class="btn btn-default" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i> Add Data</a> &nbsp 
                <a class="btn btn-default" href="cetaksupplier.php"><i class="fa fa-print"></i> Print Data</a>
              <div class="box-tools">
                <form action="carisupplier.php" method="get">
                <div class="input-group input-group-sm" style="width: 250px;">
                  <input type="text" name="cari_supplier" class="form-control pull-right" placeholder="Search..">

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
                $pilih = "select * from tblsupplier order by Nama_Supplier asc";
                $result = mysqli_query($con, $pilih) or die('Data not found!');
                $total = mysqli_num_rows($result);

                if($total > 0){
                    echo '<tr> <th>No</th> <th>Name</th> <th>Address</th> <th>Telp</th> <th>City</th> <th colspan="2">Action</th> </tr>';
                    $t = 1;
                    while($user_data = mysqli_fetch_array($result)){
                    ?>
                    <tr>
                    <td><?php echo $t ?></td>
                    <td><?php echo $user_data['Nama_Supplier']; ?></td>
                    <td><?php echo $user_data['Alamat_Supplier']; ?></td>
                    <td><?php echo $user_data['No_Telp']; ?></td>
                    <td><?php echo $user_data['Kota']; ?></td>
                    <td><a href="#" onclick="modalEdit(<?php echo $user_data['ID_Supplier']; ?>)" data-target="#modal-edit"><i class="fa fa-pencil"></i> Change</a></td>
                    <td><a href="#" onclick="modalDelete(<?php echo $user_data['ID_Supplier']; ?>)" data-target="#modal-delete"><i class="fa fa-trash"></i> Delete</a></td>
                    <?php
                      $t++;
                    }
                } else{
                    echo '<center>Error!</center></br>';
                } if($user_data = 0) {
                    echo '<center>No data</center>';
                }
              ?>
              </table>
            </div>
          </div>
        </div>
        <div class="modal fade" id="modal-default">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-plus"></i> Add Supplier</h4>
              </div>
              <form role="form" action="simpansupplier.php" method="post">
              <div class="modal-body">
                <div class="form-group">
                  <label>Name</label>
                  <input type="text" class="form-control" placeholder="Name" name="nama_supplier" required>
                </div>
                <div class="form-group">
                  <label>Address</label>
                  <textarea class="form-control" rows="3" placeholder="Address" name="alamat_supplier" required></textarea>
                </div>
                <div class="form-group">
                  <label>Telephone</label>
                  <input type="number" class="form-control" placeholder="Telephone" name="no_telp" required>
                </div>
                <div class="form-group">
                  <label>City</label>
                  <input type="text" class="form-control" placeholder="City" name="kota" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Save</button>
              </div>
              </form>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
        <div class="modal fade" id="modal-edit">
          <div class="modal-dialog">
                  
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
        <div class="modal fade" id="modal-delete">
          <div class="modal-dialog">
                  
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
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
<script>
  function modalEdit(id) {
    $.ajax({
      url : "ubahsupplier.php",
      type : "POST",
      data : {
        id : id
      },
      success : function(response) {
        $("#modal-edit").children(".modal-dialog").html("");
        $("#modal-edit").children(".modal-dialog").html(response);
      }
    });
    $("#modal-edit").modal({"backdrop" : "static"});
  }
  function modalDelete(id) {
    $.ajax({
      url : "hapussupplierverify.php",
      type : "POST",
      data : {
        id : id
      },
      success : function(response) {
        $("#modal-delete").children(".modal-dialog").html("");
        $("#modal-delete").children(".modal-dialog").html(response);
      }
    });
    $("#modal-delete").modal({"backdrop" : "static"});
  }
</script>
</body>
</html>
