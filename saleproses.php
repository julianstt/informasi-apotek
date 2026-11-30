<?php

require('db.php');
$penjualan = $_POST['ID_Penjualan'];
$user = $_POST['id_user'];
$pelanggan = $_POST['ID_Pelanggan'];
$tgl_transaksi = date("Y-m-d H:i:s");
$total = $_POST['total'];
$bayar = $_POST['bayar'];
$kembali = $_POST['kembali'];
$keterangan = $_POST['keterangan'];
$obat = $_POST['ID_Obat'];
$terjual = $_POST['qty'];
$subtotal = $_POST['subtotal'];


$query_1 = "INSERT INTO tblpenjualan (ID_Penjualan, ID_User, ID_Pelanggan, Tgl_Transaksi, Total_Bayar, Jumlah_Bayar, Kembali, 
Keterangan) VALUES ('$penjualan', '$user', '$pelanggan', '$tgl_transaksi', '$total', '$bayar', '$kembali', '$keterangan')";
$result_1 = mysqli_query($con,$query_1) or die(mysqli_error($con));

$error = "";
foreach($obat as $key => $value) {
    $obat_obat = $obat[$key];
    $terjual_terjual = $terjual[$key];
    $subtotal_subtotal = $subtotal[$key];
    $query_2 = "INSERT INTO detail_penjualan (ID_Penjualan, ID_Obat, Jumlah_Terjual, Subtotal)
    VALUES ('$penjualan', $obat_obat, $terjual_terjual, $subtotal_subtotal)";
    $result_2 = mysqli_query($con, $query_2) or print("Error query " . mysqli_error($con));

    $lol = mysqli_query($con, "select * from tblobat where ID_Obat = '$obat_obat'");
    $data=mysqli_fetch_array($lol);
    $sisa=$data['Stok']-$terjual_terjual;
    $query_3 = "update tblobat set Stok='$sisa' where ID_Obat = '$obat_obat'";
    $result_3 = mysqli_query($con, $query_3) or print("Error:" . mysqli_error($con));
}

die ("<script>alert('Data Saved');location.href='penjualan.php'</script>");

?>
