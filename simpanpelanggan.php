<?php

$pelanggan = $_POST['nama_pelanggan'];
$alamat = $_POST['alamat_pelanggan'];
$no_hp = $_POST['no_hp'];

$link = mysqli_connect('localhost','root','','informasi_apotek');
$sql = "insert into tblpelanggan (nama_pelanggan,alamat_pelanggan,no_hp) values ('$pelanggan','$alamat','$no_hp')";
$result = mysqli_query($link,$sql) or die('Fail to save data!');
die ("<script>alert('Data Saved');location.href='pelanggan.php'</script>");

?>