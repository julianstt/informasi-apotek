<?php
include "db.php";
$id_kategori = $_POST['id_kategori'];
$sql = "delete from tblkategori where id_kategori = '$_POST[id_kategori]'";
$result = mysqli_query($con, $sql) or die ('<script>alert("Failed to delete data!"); location.href="kategori.php"</script>');
die ('<script>alert("Data Deleted"); location.href="kategori.php"</script>');

?>