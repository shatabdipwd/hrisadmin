<?php include_once("common/connection.php");
$query="delete from hrtoffice where OfficeID='".$_GET['oid']."'";
$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
header('Location:setOffice.php');
?>