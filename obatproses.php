<?php

$link = mysqli_connect('localhost', 'root', '', 'informasi_apotek');
$obat = $_POST['nama_obat'];
$kategori = $_POST['id_kategori'];
$jual = $_POST['harga_jual'];
$beli = $_POST['harga_beli'];
$stok = $_POST['stok'];
$satuan = $_POST['satuan'];
// $expired = $_POST['tgl_expired'];
$ID_Obat = $_POST['ID_Obat'];
$sql= "update tblobat set nama_obat = '$obat', id_kategori = '$kategori', harga_jual = '$jual', 
harga_beli = '$beli', stok = '$stok', satuan = '$satuan' WHERE ID_Obat = '$_POST[ID_Obat]'";
$result = mysqli_query($link, $sql) or die('Fail to save data!');
die ("<script>alert('Data Saved');location.href='obat.php'</script>"); 

?>