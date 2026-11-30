<?php
include "db.php";
$ID_Pembelian = $_POST['ID_Pembelian'];
mysqli_query($con, "delete from tblpembelian where ID_Pembelian = '$_POST[ID_Pembelian]'") or die ('<script>alert("Failed to delete data!"); location.href="pembelian.php"</script>');
mysqli_query($con, "delete from detail_pembelian where ID_Pembelian = '$_POST[ID_Pembelian]'") or die ('<script>alert("Failed to delete data!"); location.href="pembelian.php"</script>');
die ('<script>alert("Data deleted"); location.href="pembelian.php"</script>');

?>