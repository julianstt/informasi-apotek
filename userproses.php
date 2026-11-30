<?php
require('db.php');
$name = $_POST['name'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$id_user = $_POST['id_user'];
$sql= "update tbluser set name = '$name', email = '$email', username = '$username', password = '".md5($password)."' WHERE id_user = '$_POST[id_user]'";
$result = mysqli_query($con, $sql) or die('Failed to save data!');
die ("<script>alert('Data Changed');location.href='user.php'</script>");
?>