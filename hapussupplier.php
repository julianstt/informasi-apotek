<?php
include "db.php";
$ID_Supplier = $_POST['ID_Supplier'];
$sql = "delete from tblsupplier where ID_Supplier = '$_POST[ID_Supplier]'";
$result = mysqli_query($con, $sql) or die ('<script>alert("Failed to delete data!"); location.href="supplier.php"</script>');
die ('<script>alert("Data deleted"); location.href="supplier.php"</script>');

?>