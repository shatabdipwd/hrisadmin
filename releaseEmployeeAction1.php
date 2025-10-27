<?php	
	include_once("common/header.php");
	$strStatusDate = date('Y-m-d');
	
	$query2="UPDATE hrtpost SET hrtpost.EmpID=0, hrtpost.VacantDate='".$strStatusDate."' WHERE hrtpost.PostID=".$_GET['PostID'];
	$result2=mysqli_query($conn, $query2) or die(mysqli_error($conn));

	/*$query4="SELECT hrposting.PostingID FROM hrposting WHERE hrposting.EmpID=".$_SESSION['UpdateID']." AND hrposting.ToDate='0000-00-00'";
	$result4=mysqli_query($conn, $query4) or die(mysqli_error($conn));
	$row4=mysqli_fetch_array($result4); */
	
	$query3="UPDATE hrposting SET hrposting.ToDate='".$strStatusDate."' WHERE hrposting.PostingID=".$_GET['PostingID'];
	$result3=mysqli_query($conn, $query3) or die(mysqli_error($conn));
	
	$query5="INSERT into hrrelease(EmpID, OfficeID, ReleaseDate) values('".$_GET['EmpID']."','".$_GET['OfficeID']."','".$strStatusDate."')";
	$result5=mysqli_query($conn, $query5) or die(mysqli_error($conn));
	
	$query2="UPDATE hrreleaserequest SET hrreleaserequest.IsReleased=0 WHERE hrreleaserequest.EmpID=".$_GET['EmpID'];
	$result2=mysqli_query($conn, $query2) or die(mysqli_error($conn));
	
	header('Location:releaseEmployee.php');
	?>