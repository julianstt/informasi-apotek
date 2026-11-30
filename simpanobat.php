<?php
require('db.php');

$nama_obat = $_POST['nama_obat'];
$kategori = $_POST['id_kategori'];
$jual = $_POST['harga_jual'];
$beli = $_POST['harga_beli'];
$stok = $_POST['stok'];
$satuan = $_POST['satuan'];
// $expired = $_POST['tgl_expired'];

$cek = mysqli_num_rows(mysqli_query($con, "select * from tblobat where Nama_Obat='$nama_obat'"));
if($cek > 0){
    echo "<script>alert('Nama obat sudah ada');location.href='obat.php'</script>";
}else{
    $sql = "insert into tblobat (id_kategori,nama_obat,harga_jual,harga_beli,stok,satuan) values ('$kategori','$nama_obat','$jual', '$beli', '$stok', '$satuan')";
    $result = mysqli_query($con,$sql) or die('Fail to save data!');
    die ("<script>alert('Data Saved');location.href='obat.php'</script>");
}
?>