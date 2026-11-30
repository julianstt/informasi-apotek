<?php
require('db.php');
$name = $_POST['name'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$trn_date = date("Y-m-d H:i:s");

$sql = "insert into tbluser (name,username,email,password,trn_date) values ('$name','$username', '$email', '".md5($password)."', '$trn_date')";
$result = mysqli_query($con,$sql) or die('Failed to save data!');
die ("<script>alert('Data Saved');location.href='user.php'</script>");

?>