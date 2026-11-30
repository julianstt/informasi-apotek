<?php

require('db.php');
$pembelian = $_POST['ID_Pembelian'];
$user = $_POST['id_user'];
$transaksi = date("Y-m-d H:i:s");
$supplier = $_POST['ID_Supplier'];
$jual = $_POST['harga_jual'];
$beli = $_POST['harga_beli'];
$stok = $_POST['stok'];
$total = $_POST['total'];
$expired = $_POST['expired'];
$keterangan = $_POST['keterangan'];
$obat = $_POST['ID_Obat'];
$terjual = $_POST['qty'];
// print_r($_POST);die;


$query_1 = "INSERT INTO tblpembelian (ID_Pembelian, id_user, ID_Supplier, Tgl_Pembelian, Total_Bayar,  
Keterangan) VALUES ('$pembelian', '$user', '$supplier', '$transaksi', '$total', '$keterangan')";
$result_1 = mysqli_query($con,$query_1) or die(mysqli_error($con));

$error = "";
foreach($obat as $key => $value) {
    $obat_obat = $obat[$key];
    $terjual_terjual = $terjual[$key];
    $ngedol = $jual[$key];
    $nuku = $beli[$key];
    $nyetok = $stok[$key];
    $ede = $expired[$key];
    $query_2 = "INSERT INTO detail_pembelian (ID_Pembelian, ID_Obat, Satuan, Jumlah_Beli, Harga_Jual, Harga_Beli, Tgl_Expired)
    VALUES ('$pembelian', '$obat_obat', '$nyetok', '$terjual_terjual', '$ngedol', '$nuku', '$ede')";
    $result_2 = mysqli_query($con, $query_2) or print("Error query " . mysqli_error($con));

    $lol = mysqli_query($con, "select * from tblobat where ID_Obat = '$obat_obat'");
    $data = mysqli_fetch_array($lol);
    $sisa = $data['Stok']+$terjual_terjual;
    $query_3 = "update tblobat set Stok = '$sisa' where ID_Obat = '$obat_obat'";
    $result_3 = mysqli_query($con, $query_3) or print("Error: " . mysqli_error($con));
}
die ("<script>alert('Data Saved');location.href='pembelian.php'</script>");
?>
