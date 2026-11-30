<?php
include "db.php";
$id_user = $_POST['id_user'];
$sql = "delete from tbluser where id_user = '$_POST[id_user]'";
$result = mysqli_query($con, $sql) or die ('<script>alert("Failed to delete data!"); location.href="user.php"</script>');
die ('<script>alert("Data deleted"); location.href="user.php"</script>');

?>