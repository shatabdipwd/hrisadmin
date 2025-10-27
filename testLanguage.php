<?php
include_once("common/connection.php");
$sql="SELECT * FROM hrtlanguage";
$result=mysqli_query($conn, $sql);
echo json_encode($result);
		
?>