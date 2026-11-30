<?php 
require('db.php');
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Medicine Data | Pharmacy Information</title>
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
            <i class="fa fa-file-text-o"></i> <span>Report</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="lap_duek.php"><i class="fa fa-circle-o"></i> Laporan Duek</a></li>
          </ul>
        </li>
      </ul>
    </section>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>
        Medicine Data
      </h1>
    </section>
    <section class="content">
    <div class="row">
    <?php 
      $periksa=mysqli_query($con, "select * from tblobat where Stok <=5");
      $embo = mysqli_num_rows($periksa);
      if($embo > 0){
        while($q=mysqli_fetch_array($periksa)){	
          if($q['Stok']<=3){	
            ?>	
            <script>
              $(document).ready(function(){
                $('#pesan_sedia').css("color","red");
                $('#pesan_sedia').append("<span class='glyphicon glyphicon-asterisk'></span>");
              });
            </script>
            <?php
            echo "<div class='callout callout-danger'><i class='fa fa-bullhorn'></i> Stok  <a style='color:red'>". $q['Nama_Obat']."</a> yang tersisa sudah kurang dari 5, silahkan pesan lagi !</div>";	
          }
        }
      }
    ?>
        <div class="col-xs-12">
        <!-- <div class="callout callout-danger">
                <p><i class="fa fa-bullhorn"></i> There is a problem that we need to fix. A wonderful serenity has taken possession of my entire soul,
                  like these sweet mornings of spring which I enjoy with my whole heart.</p>
              </div> -->
          <div class="box">
            <div class="box-header">
                <a class="btn btn-default" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i> Add Data</a> &nbsp 
              <div class="box-tools">
              <form action="" method="get" id="golekObat">
                <div class="input-group input-group-sm" style="width: 250px;">
                  <input type="text" id="cari_obat" name="cari_obat" class="form-control pull-right" placeholder="Search...">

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
                $golek = $_GET['cari_obat'];
                $pilih = "select * from tblobat inner join tblkategori using (id_kategori) where Nama_Obat like '%$golek%'";
                $result = mysqli_query($con, $pilih) or die('Data not found!');
                $total = mysqli_num_rows($result);

                if($total > 0){
                    echo '<tr> <th>No</th> <th>Name</th> <th>Category</th> <th>Sale Price</th> <th>Buy Price</th> <th>Stock</th> <th>Unit</th> <th>Expired Date</th> <th colspan="2">Action</th> </tr>';
                    $t = 1;
                    $now = new DateTime;
                    while($user_data = mysqli_fetch_array($result)){
                      $expired = $user_data['Tgl_Expired'];
                      $date_expired = new DateTime($expired);
                      $diff = $now->diff($date_expired);
                    ?>
                    <tr>
                    <td><?php echo $t ?></td>
                    <td><?php echo $user_data['Nama_Obat']; ?></td>
                    <td><?php echo $user_data['kategori_obat']; ?></td>
                    <td>Rp. <?php echo $user_data['Harga_Jual']; ?></td>
                    <td>Rp. <?php echo $user_data['Harga_Beli']; ?></td>
                    <td <?php $stok = $user_data['Stok'];echo $stok <= 10 ? "class='bg-danger text-white'":"" ?>><?php echo $stok ?></td>
                    <td><?php echo $user_data['Satuan']; ?></td>
                    <td <?php echo $diff->days < 30 ? "class='bg-danger text-white'" : "" ?> ><?php echo date('d-m-Y', strtotime($expired)); ?></td>
                    <td><a href="#" onclick="modalEdit(<?php echo $user_data['ID_Obat']; ?>)" data-target="#modal-edit"><i class="fa fa-pencil"></i> Change</a></td>
                    <td><a href="#" onclick="modalDelete(<?php echo $user_data['ID_Obat']; ?>)" data-target="#modal-delete"><i class="fa fa-trash"></i> Delete</a></td>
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
                <h4 class="modal-title"><i class="fa fa-plus"></i> Add Medicine</h4>
              </div>
              <form role="form" action="simpanobat.php" method="post">
              <div class="modal-body">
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
                  echo '<select name="id_kategori" class="form-control" onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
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
                  <input type="number" class="form-control" id="harga_jual" onkeyup="validate_price(this)" placeholder="Rp. " name="harga_jual" required>
                  <small class="text-danger"></small>
                </div>
                <div class="form-group">
                  <label>Buy Price</label>
                  <input type="number" class="form-control" id="harga_beli" onkeyup="validate_price(this)" placeholder="Rp. " name="harga_beli" required>
                  <small class="text-danger"></small>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Stock</label>
                    <input type="number" class="form-control" placeholder="Stock" name="stok" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Unit</label>
                    <select name="satuan" class="form-control">
                      <option value="" selected disabled>Choose Unit</option>
                      <option value="Rim">Rim</option>
                      <option value="Sachet">Sachet</option>
                      <option value="Pack">Pack</option>
                      <option value="Box">Box</option>
                      <option value="Bottle">Bottle</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label>Expired Date</label>
                  <input type="date" class="form-control" placeholder="Expired Date" name="tgl_expired" required>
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
      url : "ubahobat.php",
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
      url : "hapusobatverify.php",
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

  function validate_price(object) {
    var harga_jual = $("#harga_jual");
    var harga_beli = $("#harga_beli");
    var focused_input = $(object);

    $("input[type='number']").next("small").text("");
    $("input[type='number']").removeClass("text-danger");

    if(eval(harga_jual.val()) > eval(harga_beli.val())) {
      // bener  
    } else {
      // salah

      focused_input.next().text("*Harga jual harus lebih dari harga beli");
      focused_input.addClass("text-danger");
    }
  }
</script>
</body>
</html>
