<?php 
require('db.php');
include('auth.php');

if(isset($_GET['action']) && $_GET['action']=="add"){ 
  $id=intval($_GET['id']);     
  if(isset($_SESSION['cart'][$id])){ 
    $_SESSION['cart'][$id]['quantity']++;     
  } else{ 
    $sql_s="SELECT * FROM tblobat WHERE id_obat={$id}"; 
    $query_s=mysqli_query($con, $sql_s); 
    if(mysqli_num_rows($query_s)!=0){ 
      $row_s=mysqli_fetch_array($query_s);
      $_SESSION['cart'][$row_s['ID_Obat']]=array( 
        "quantity" => 1, 
        "price" => $row_s['Harga_Jual'] 
      );
    } else{ 
        $message="This product id it's invalid!";    
      } 
  } 
}

if(isset($_POST['submit'])){
  echo "<script>console.log(".json_encode($_POST['quantity']).")</script>";
  foreach($_POST['quantity'] as $key => $val) { 
      if($val==0) { 
          unset($_SESSION['cart'][$key]); 
      } else{ 
          $_SESSION['cart'][$key]['quantity']=$val; 
      } 
  } 
    
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Choose Medicine – Sale Transaction | Pharmacy Information </title>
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
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/smoothness/jquery-ui.css">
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
        <li class="treeview\">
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
      <h1>
        Choose Medicine
      </h1>
    </section>
    <section class="content">
    <div class="row">
        <div class="col-xs-6">
          <div class="box">
            <div class="box-header">
                <div class="input-group input-group-sm" style="width: 250px;">
                  <input type="text" class="form-control pull-right" placeholder="Search..." id="nama_obat">
                  <div class="input-group-btn">
                    <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                  </div>
                </div>
            </div>
            <div class="box-body table-responsive no-padding">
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
            <!-- <input type="text" value="<?php echo $newID; ?>"> -->
              <table class="table table-hover">
              <tr> 
                <th>No</th> 
                <th>Name</th> 
                <th>Price</th> 
                <th>Action</th> 
              </tr>
              <?php
                $pilih = "select * from tblobat";
                $result = mysqli_query($con, $pilih) or die('Data not found!');
                $t = 1;
                while($row = mysqli_fetch_array($result)){
              ?>
              <tr>
                <td><?php echo $t ?></td>
                <td><?php echo $row['Nama_Obat']; ?></td>
                <td>Rp. <?php echo $row['Harga_Jual']; ?></td>
                <td><a href="tambah.php?action=add&id=<?php echo $row['ID_Obat'];?>"><i class="fa fa-cart-plus"></i> Add</a></td>
              <?php
                $t++;
                }
              ?>
              </table>
            </div>
            <div class="box-footer">
              <a class="btn btn-primary" href="penjualan.php"><i class="fa fa-toggle-left"></i> Back</a>
            </div>
          </div>
          </div>
          <div class="row">
            <div class="col-xs-6">
              <div class="box">
                <div class="header">
                  <h4>&nbsp Your Cart: </h4>
                </div>
                <div class="box-body table-responsive no-padding">
                <form action="" method="post">
                <table class="table table-hover">
                <?php 
                  if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){ 
                    $sql="SELECT * FROM tblobat WHERE ID_Obat IN ("; 
                    foreach($_SESSION['cart'] as $id => $value) { 
                      $sql.=$id.","; 
                    }
                    $sql = substr($sql, 0, -1).") ORDER BY Nama_Obat ASC"; 
                    $query = mysqli_query($con, $sql); 
                    $total = mysqli_num_rows($query);
                    if($total > 0){
                      echo "
                      <tr>
                        <th>Name</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Items Price</th>
                      </tr>";
                      while($row = mysqli_fetch_array($query)){ 
                ?> 
                <tr>
                  <td><?php echo $row['Nama_Obat']; ?></td>
                  <td><input type="number" onchange="autoUpdate()" class="col-xs-3 form-control" name="quantity[<?php echo $row['ID_Obat']?>]" value="<?php echo $_SESSION['cart'][$row['ID_Obat']]['quantity'] ?>"></td>
                  <td>Rp. <?php echo $row['Harga_Jual']; ?></td>
                  <td>Rp. <?php echo $_SESSION['cart'][$row['ID_Obat']]['quantity']*$row['Harga_Jual'] ?></td>
                </tr> 
                <?php 
                    } 
                  }elseif($row = 0){ 
                    echo "<p> &nbsp Your Cart is empty. Please add some products.</p>"; 
                  }
                  echo "<p>&nbsp To remove an item set its quantity to 0.</p>"; 
                  echo '&nbsp <a class="btn btn-success" href="cart.php"><i class="fa fa-shopping-cart"></i> View Cart</a> &nbsp <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-refresh"></i> Update Cart</button>';
                }
                else{ 
                    echo "<p> &nbsp Your Cart is empty. Please add some products.</p>"; 
                }
                ?> 
                </table>
                </div>
                </form>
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
<script src="//code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="//code.jquery.com/ui/1.12.0/jquery-ui.min.js"></script>
<script>
$(function() {
  $( "#nama_obat" ).autocomplete({
    source: 'cariobat-keranjang.php'
  });
});

function autoUpdate(){
  
}
</script>
</body>
</html>
