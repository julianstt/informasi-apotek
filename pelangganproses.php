<?php
include "db.php";
$nama = $_POST['nama_pelanggan'];
$alamat = $_POST['alamat_pelanggan'];
$no_hp = $_POST['no_hp'];
$ID_Pelanggan = $_POST['ID_Pelanggan'];
$sql= "update tblpelanggan set nama_pelanggan = '$nama', alamat_pelanggan = '$alamat', no_hp = '$no_hp' WHERE ID_Pelanggan = '$_POST[ID_Pelanggan]'";
$result = mysqli_query($con, $sql) or die('Fail to save data!');
die ("<script>alert('Data Saved');location.href='pelanggan.php'</script>");
?>