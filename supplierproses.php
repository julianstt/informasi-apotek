<?php
include "db.php";
$nama_supplier = $_POST['nama_supplier'];
$alamat = $_POST['alamat_supplier'];
$no_telp = $_POST['no_telp'];
$kota = $_POST['kota'];
$ID_Supplier = $_POST['ID_Supplier'];
$sql= "update tblsupplier set nama_supplier = '$nama_supplier', alamat_supplier = '$alamat', No_Telp = '$no_telp', Kota = '$kota' WHERE ID_Supplier = '$_POST[ID_Supplier]'";
$result = mysqli_query($con, $sql) or die('Failed to save data!');
die ("<script>alert('Data Saved');location.href='supplier.php'</script>");
?>