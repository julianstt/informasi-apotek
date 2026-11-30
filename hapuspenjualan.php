<?php
    include "db.php";
    $ID_Penjualan = $_POST['ID_Penjualan'];
    mysqli_query($con, "delete from tblpenjualan where ID_Penjualan = '$_POST[ID_Penjualan]'") or die ('<script>alert("Failed to delete data!"); location.href="penjualan.php"</script>');
    mysqli_query($con, "delete from detail_penjualan where ID_Penjualan = '$_POST[ID_Penjualan]'") or die ('<script>alert("Failed to delete data!"); location.href="penjualan.php"</script>');
    die ('<script>alert("Data deleted"); location.href="penjualan.php"</script>');

?>