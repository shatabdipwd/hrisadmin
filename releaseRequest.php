<?php	
	include_once("common/header.php");
	$strStatusDate = date('Y-m-d');
	$officeid=$_SESSION['OfficeID'];
	$query5="INSERT into hrreleaserequest(EmpID, OfficeID, RequestOfficeID, ReleaseRequestDate) 
	values('".$_GET['EmpID']."','".$_GET['OfficeID']."', '".$officeid."','".$strStatusDate."')";
	$result5=mysqli_query($conn, $query5) or die(mysqli_error($conn));
	header('Location: myemployee.php');
	?>