<?php include_once("common/connection.php");

if($_GET['type']=='post') {
$query="update hrtpost set IsActive=0 where PostID='".$_GET['pid']."'";
$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
header('Location:setPost.php');
}

if($_GET['type']=='batch') {
$query="update hrtbcsbatch set IsActive=0 where BatchID='".$_GET['bid']."'";
$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
header('Location:setBCSBatch.php');
}

if($_GET['type']=='payscale') {
$query="update hrtpayscale set IsActive=0 where PayScaleID='".$_GET['psid']."'";
$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
header('Location:setPayScale.php');
}

if($_GET['type']=='office') {
$query="update hrtoffice set IsActive=0 where OfficeID='".$_GET['oid']."'";
$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
header('Location:setOffice.php');
}

?>