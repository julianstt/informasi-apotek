<?php
include 'db.php';
$ID_Obat = $_POST['ID_Obat'];
$sql = "delete from tblobat where ID_Obat = '$_POST[ID_Obat]'";
$result = mysqli_query($con, $sql) or die ('<script>alert("Failed to delete data!"); location.href="obat.php"</script>');
die ('<script>alert("Data Deleted"); location.href="obat.php"</script>');
?>