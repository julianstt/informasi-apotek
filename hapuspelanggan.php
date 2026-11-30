<?php
include "db.php";
$ID_Pelanggan = $_POST['ID_Pelanggan'];
$sql = "delete from tblpelanggan where ID_Pelanggan = '$_POST[ID_Pelanggan]'";
$result = mysqli_query($con, $sql) or die ('<script>alert("Failed to delete!"); location.href="pelanggan.php"</script>');
die ('<script>alert("Data Deleted"); location.href="pelanggan.php"</script>');

?>