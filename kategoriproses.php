<?php
include "db.php";
$kategori = $_POST['kategori_obat'];
$id_kategori = $_POST['id_kategori'];
$sql= "update tblkategori set kategori_obat = '$kategori' WHERE id_kategori = '$_POST[id_kategori]'";
$result = mysqli_query($con, $sql) or die('Failed to save data!');
die ("<script>alert('Data Saved');location.href='kategori.php'</script>");
?>