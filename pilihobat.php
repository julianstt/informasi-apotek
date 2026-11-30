<?php
include("auth.php");
require("db.php");
$connect = mysqli_connect('localhost', 'root', '', 'informasi_apotek');  
if(isset($_POST["add_to_cart"])){  
    if(isset($_SESSION["shopping_cart"])){  
        $item_array_id = array_column($_SESSION["shopping_cart"], "item_id");  
        if(!in_array($_GET["id"], $item_array_id)){  
            $count = count($_SESSION["shopping_cart"]);  
            $item_array = array(  
                'item_id' => $_GET["id"],  
                'item_name' => $_POST["hidden_name"],  
                'item_price' => $_POST["hidden_price"],  
                'item_quantity' => $_POST["quantity"]  
            );  
            $_SESSION["shopping_cart"][$count] = $item_array;  
           } else{  
                echo '<script>alert("Item Already Added")</script>';  
                echo '<script>window.location="pilihobat.php"</script>';  
           }  
    } else{  
        $item_array = array(  
            'item_id' => $_GET["id"],  
            'item_name' => $_POST["hidden_name"],  
            'item_price' => $_POST["hidden_price"],  
            'item_quantity' => $_POST["quantity"]  
        );  
        $_SESSION["shopping_cart"][0] = $item_array;  
    }  
}  
if(isset($_GET["action"])){  
    if($_GET["action"] == "delete"){  
        foreach($_SESSION["shopping_cart"] as $keys => $values){  
            if($values["item_id"] == $_GET["id"]){  
                unset($_SESSION["shopping_cart"][$keys]);  
                echo '<script>alert("Item Removed")</script>';  
                echo '<script>window.location="pilihobat.php"</script>';  
            }  
        }  
    }  
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Pilih Obat – Transaksi Penjualan | Sistem Informasi Apotek</title>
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
        <li class="active">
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
        Pilih Obat
      </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="box">
                <div class="box-header">
                <?php
                  mysql_connect("localhost","root","");  
                  mysql_select_db("informasi_apotek");  
                  $result = mysql_query("select * from tblpelanggan");
                  $jsArray = "var prdName = new Array();\n";
                  echo '<select name="id_kategori" class="form-control" onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
                  echo '<option selected disabled>Pilih Pelanggan</option>';
                  while ($row = mysql_fetch_array($result)) {
                  echo '<option value="' . $row['ID_Pelanggan'] . '">' . $row['Nama_Pelanggan'] . '</option>';
                  $jsArray .= "prdName['" . $row['ID_Pelanggan'] . "'] = '" . addslashes($row['Nama_Pelanggan']) . "';\n";
                  }
                  echo '</select>';
                ?>
                </div><br>
                <div class="box-body">
                <?php  
                $query = "SELECT * FROM tblobat ORDER BY ID_Obat ASC";  
                $result = mysqli_query($connect, $query);  
                if(mysqli_num_rows($result) > 0){  
                    while($row = mysqli_fetch_array($result)){  
                ?> 
                <div class="col-md-4">  
                    <form method="post" action="pilihobat.php?action=add&id=<?php echo $row["ID_Obat"]; ?>">  
                        <div style="border:1px solid #333; background-color:#f1f1f1; border-radius:5px; padding:16px; margin-top:10px;" align="center">
                        <h4 class="text-info"><?php echo $row["Nama_Obat"]; ?></h4>  
                        <h4 class="text-danger">Rp. <?php echo $row["Harga_Jual"]; ?></h4>  
                        <input type="text" name="quantity" class="form-control" value="1" />  
                        <input type="hidden" name="hidden_name" value="<?php echo $row["Nama_Obat"]; ?>" />  
                        <input type="hidden" name="hidden_price" value="<?php echo $row["Harga_Jual"]; ?>" />  
                        <input type="submit" name="add_to_cart" style="margin-top:5px;" class="btn btn-success" value="Add to Cart" />  
                        </div>  
                    </form>  
                </div>
                <?php  
                    }  
                }  
                ?>  
                <div style="clear:both"></div>
                <br/>
                <div class="table-responsive">  
                <table class="table table-bordered">  
                    <tr>  
                        <th width="40%">Item Name</th>  
                        <th width="10%">Quantity</th>  
                        <th width="20%">Price</th>  
                        <th width="15%">Total</th>  
                        <th width="5%">Action</th>  
                    </tr>  
                    <?php   
                        if(!empty($_SESSION["shopping_cart"])){  
                            $total = 0;  
                            foreach($_SESSION["shopping_cart"] as $keys => $values){  
                    ?>  
                    <tr>  
                        <td><?php echo $values["item_name"]; ?></td>  
                        <td><?php echo $values["item_quantity"]; ?></td>  
                        <td>Rp. <?php echo $values["item_price"]; ?></td>  
                        <td>Rp. <?php echo number_format($values["item_quantity"] * $values["item_price"], 2); ?></td>  
                        <td><a href="pilihobat.php?action=delete&id=<?php echo $values["item_id"]; ?>"><span class="text-danger">Remove</span></a></td>  
                    </tr>  
                    <?php  
                        $total = $total + ($values["item_quantity"] * $values["item_price"]);  
                    }  
                    ?>  
                    <tr>  
                       <td colspan="3" align="right">Total</td>  
                       <td align="right">Rp. <?php echo number_format($total, 2); ?></td>  
                       <td></td>  
                    </tr>  
                    <?php  
                      }  
                    ?>  
                </table>  
            </div>
                </div>
                <div class="box-footer">
                    <a href="penjualan.php" class="btn btn-primary">Back</a>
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
