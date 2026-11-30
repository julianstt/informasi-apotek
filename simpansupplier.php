<?php

$nama_supplier = $_POST['nama_supplier'];
$alamat = $_POST['alamat_supplier'];
$no_telp = $_POST['no_telp'];
$kota = $_POST['kota'];

$link = mysqli_connect('localhost','root','','informasi_apotek');
$sql = "insert into tblsupplier (nama_supplier,alamat_supplier,no_telp,kota) values ('$nama_supplier','$alamat','$no_telp', '$kota')";
$result = mysqli_query($link,$sql) or die('Fail to save data!');
die ("<script>alert('Data saved');location.href='supplier.php'</script>");

?>