<?php

$kategori_obat = $_POST['kategori_obat'];

$link = mysqli_connect('localhost','root','','informasi_apotek');
$sql = "insert into tblkategori (kategori_obat) values ('$kategori_obat')";
$result = mysqli_query($link,$sql) or die('Fail to save data!');
die ("<script>alert('Data Saved');location.href='kategori.php'</script>");

?>