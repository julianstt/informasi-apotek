<?php
require('db.php');
include("auth.php");  
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>View Cart – Sale Transaction | Pharmacy Information</title>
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
      <span class="logo-lg"><i class="fa fa-medkit"></i> Pharmacy Information</span>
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
            <i class="fa fa-home"></i> <span>Home</span>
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
            <li><a href="kategori.php"><i class="fa fa-circle-o"></i> Category</a></li>
            <li><a href="obat.php"><i class="fa fa-circle-o"></i> Medicine Data</a></li>
            <li><a href="supplier.php"><i class="fa fa-circle-o"></i> Supplier Data</a></li>
            <li><a href="pelanggan.php"><i class="fa fa-circle-o"></i> Customer Data</a></li>
            <li><a href="user.php"><i class="fa fa-circle-o"></i> User Data</a></li>
          </ul>
        </li>
        <li class="treeview active">
          <a href="#">
            <i class="fa fa-money"></i>
            <span>Transaction</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="penjualan.php"><i class="fa fa-circle-o"></i> Sale</a></li>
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
      <a href="tambah.php" class="btn btn-primary"><i class="fa fa-cart-plus"></i> Continue Shopping</a>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-xs-6">
                <div class="box">
                    <div class="box-body table-responsive no-padding">
                    <form action="saleproses.php" method="post" name="autoSumForm">
                    <?php 
                    $select = "SELECT max(ID_Penjualan) AS penjualan FROM tblpenjualan";
                    $query = mysqli_query($con, $select);
                    $data = mysqli_fetch_array($query);
                    $dodol = $data['penjualan'];
                    $max = (int) substr($dodol, 3, 3);
                    $max++;
                    $char = "TR";
                    $newID = $char.sprintf("%03s", $max);
                    ?>
                    <input type="hidden" value="<?php echo $newID; ?>" name="ID_Penjualan">
                        <table class="table table-hover">
                            <tr>
                                <th>Name</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Items Price</th>
                            </tr>
                        <?php
                            $sql="SELECT * FROM tblobat WHERE ID_Obat IN (";   
                            foreach($_SESSION['cart'] as $id => $value) { 
                                $sql.=$id.","; 
                            } 
                            $sql=substr($sql, 0, -1).") ORDER BY Nama_Obat ASC"; 
                            $query=mysqli_query($con, $sql); 
                            $totalprice=0; 
                            $total = mysqli_num_rows($query);
                            if($total > 0){
                                while($row=mysqli_fetch_array($query)){ 
                                    $subtotal=$_SESSION['cart'][$row['ID_Obat']]['quantity']*$row['Harga_Jual']; 
                                    $totalprice+=$subtotal;
                        ?>
                        <input type="hidden" value="<?php echo $row['ID_Obat']; ?>" name="ID_Obat[]">
                        <input type="hidden" value="<?php echo $_SESSION['cart'][$row['ID_Obat']]['quantity'] ?>" name="qty[]">
                        <input type="hidden" value="<?php echo $_SESSION['cart'][$row['ID_Obat']]['quantity']*$row['Harga_Jual'] ?>" name="subtotal[]">
                            <tr>
                                <td><?php echo $row['Nama_Obat']; ?></td>
                                <td><?php echo $_SESSION['cart'][$row['ID_Obat']]['quantity'] ?></td>
                                <td>Rp. <?php echo $row['Harga_Jual']; ?></td>
                                <td>Rp. <?php echo $_SESSION['cart'][$row['ID_Obat']]['quantity']*$row['Harga_Jual'] ?></td>
                            </tr>
                        <?php
                                }
                            }else{ 
                              echo "<p>Your Cart is empty. Please add some products.</p>"; 
                          }
                        ?>
                            <tr>
                                <td colspan="3">Total</td>
                                <td><input type="number" class="col-xs-3 form-control" name="total" value="<?php echo $totalprice; ?>" readonly></td>
                            </tr>
                            <tr>
                              <td colspan="3">Cash</td>
                              <td><input type="number" class="col-xs-3 form-control" name="bayar" placeholder="Rp. " onFocus="startCalc();" onBlur="stopCalc();"></td>
                            </tr>
                            <tr>
                              <td colspan="3">Change</td>
                              <td><input type="number" class="col-xs-3 form-control" name="kembali" readonly onchange='tryNumberFormat(this.form.thirdBox);'></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        <div class="row">
            <div class="col-xs-6">
                <div class="box">
                    <div class="form-group">
                        <div class="box-header">
                            <h4>Addition Data</h4>
                        </div>
                        <div class="box-body">
                        <div class="form-group">
                            <label>Cashier</label>
                            <?php
                              mysql_connect("localhost","root","");  
                              mysql_select_db("informasi_apotek");  
                              $result = mysql_query("select * from tbluser");
                              $jsArray = "var prdName = new Array();\n";
                              echo '<select name="id_user" class="form-control" onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
                              echo '<option selected disabled>Choose Cashier</option>';
                              while ($row = mysql_fetch_array($result)) {
                              echo '<option value="' . $row['id_user'] . '">' . $row['name'] . '</option>';
                              $jsArray .= "prdName['" . $row['id_user'] . "'] = '" . addslashes($row['name']) . "';\n";
                              }
                              echo '</select>';
                            ?>
                          </div>
                          <div class="form-group">
                            <label>Choose Customer</label>
                            <?php
                              mysql_connect("localhost","root","");  
                              mysql_select_db("informasi_apotek");  
                              $result = mysql_query("select * from tblpelanggan");
                              $jsArray = "var prdName = new Array();\n";
                              echo '<select name="ID_Pelanggan" class="form-control" onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
                              echo '<option selected disabled>Choose Customer</option>';
                              while ($row = mysql_fetch_array($result)) {
                              echo '<option value="' . $row['ID_Pelanggan'] . '">' . $row['Nama_Pelanggan'] . '</option>';
                              $jsArray .= "prdName['" . $row['ID_Pelanggan'] . "'] = '" . addslashes($row['Nama_Pelanggan']) . "';\n";
                              }
                              echo '</select>';
                            ?>
                          </div>
                          <div class="form-group">
                            <label>Doctor's Recipe</label>
                            <textarea name="keterangan" class="form-control"></textarea>
                          </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-success"><i class="fa fa-dollar"></i> Go To Pay</button>
                        </div>
                    </div>
                </div>
                </form>
            <div>
        </div>
    </section>
  </div>
  <footer class="main-footer">
    <strong>Copyright &copy; 2019 </strong> All rights reserved.
  </footer>
</div>
<script>

function startCalc(){
  interval = setInterval("calc()",1);}
  function calc(){
  one = document.autoSumForm.total.value;
  two = document.autoSumForm.bayar.value; 
  document.autoSumForm.kembali.value = (two * 1) - (one * 1);
}

function stopCalc(){
  clearInterval(interval);
}
</script>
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
