<?php	include_once("common/header.php");

	
	$strGradationNo		= fFormatString($_POST['txtGradationNo']);
	$ce		= fFormatString($_POST['ce']);
	$strFullName		= fFormatString($_POST['txtFullName']);
	$strFullNameBn		= fFormatString($_POST['txtFullNameBn']);
	$strNationalID		= fFormatString($_POST['txtNationalID']);

	$strPhoneMobile		= fFormatString($_POST['txtPhoneMobile']);
	$strEmail			= fFormatString($_POST['txtEmail']);
	$strOffEmail		= fFormatString($_POST['txtOffEmail']);


		$queryUpdate = "UPDATE hrpersonnel SET
							GradationNo		= '".$strGradationNo."',
							ce='".$ce."',
							FullName		= '".$strFullName."',
							FullNameBn		= '".$strFullNameBn."',
							NationalID		= '".$strNationalID."',
							PhoneMobile		= '".$strPhoneMobile."',
							Email			= '".$strEmail."',
							OffEmail		= '".$strOffEmail."'
						WHERE
							EmpID=".$_SESSION['UpdateID'];

	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


/* Posting Section Start */

	$strOfficeID	= $_POST['cboZone'];
	$strPostID		= $_POST['cboPost'];

	if($_POST['txtDateFrom'] == "") {
		$strDateFrom = "0000-00-00";
	}
	else {
		$strDateFrom	= $_POST['txtDateFrom'];

		$strDate	= substr($strDateFrom, 0, 2);
		$strMonth	= substr($strDateFrom, 3, 2);
		$strYear	= substr($strDateFrom, 6, 4);
		$strDateFrom = $strYear."-".$strMonth."-".$strDate;
	}
	
	

	if($_POST['txtDateTo'] == "") {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];
		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo = $strYear."-".$strMonth."-".$strDate;
	}
	
	
	if($_POST['cboPayScale']) {
	$strPayScaleID		= $_POST['cboPayScale'];
	}
	else {
		$strPayScaleID	=1;
	}
	
	
	
	if(fFormatString($_POST['txtLastPay']) == "") {$strLastPay = 0;} else{$strLastPay = fFormatString($_POST['txtLastPay']);}
	$strDeputation		= fFormatString($_POST['txtDeputation']);
	
	
	
	if($_POST['cboCountry']) {
	$strCountryID		= $_POST['cboCountry'];
	} else {
		$strCountryID		= 1;
	}
	
	
	$query="select * from hrtpost where PostID='".$strPostID."' AND EmpID!='' AND OfficeID='".$strOfficeID."'";
	$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
	
	$queryclass="select hrofficial.ClassID from hrofficial where EmpID=".$_SESSION['sessEmpID'];
	$resultclass=mysqli_query($conn, $queryclass) or die(mysqli_error($conn));
	$rowclass=mysqli_fetch_array($resultclass);
	
	/*if(mysqli_num_rows($result)==1)
	{
		$row=mysqli_fetch_array($result);
		echo $row['EmpID']; 
		echo "<br>".$row['PostID']."<br>";
		echo $row['PostName']."&nbsp; This post already exit please add a post first";
		//$query1="insert into hrtpost('PostName','DesignationID','OfficeID','EmpID', 'IsActive') values(";
		exit();
	}*/
	
	/* search in Released Employee */
	$queryrelease="select * from hrrelease where IsReleased=1 AND EmpID='".$_SESSION['sessEmpID']."'";
	$resultrelease=mysqli_query($conn, $queryrelease) or die(mysqli_error($conn));
	if(mysqli_num_rows($resultrelease)>=1)
	{
	$queryreleaseupdate="UPDATE hrrelease SET IsReleased=0 WHERE EmpID='".$_SESSION['sessEmpID']."'";
	$resultreleaseupdate=mysqli_query($conn, $queryreleaseupdate) or die(mysqli_error($conn));
	}
	
	
	if($rowclass['ClassID']==4 || $rowclass['ClassID']==5) {
			$queryInsert = "CALL spInsPostingClass3Class4 (".$_SESSION['sessEmpID'].", ".$strPostID.", ".$strOfficeID.", 
								'".$strDateFrom."', '".$strDateTo."', 
								".$strPayScaleID.", ".$strLastPay.", '".$strDeputation."', 
								".$strCountryID.")";
	}else {
		echo $queryInsert = "CALL spInsPosting(".$_SESSION['sessEmpID'].", ".$strPostID.", ".$strOfficeID.", 
								'".$strDateFrom."', '".$strDateTo."', 
								".$strPayScaleID.", ".$strLastPay.", '".$strDeputation."', 
								".$strCountryID.")";
	}
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));
	


	//after inserting curent posting update the last post info	
	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		//header('Location: posting.php');
		header('Location: allInfoUpdate.php?updateid='.$_SESSION['UpdateID'].'&status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error in saving posting information.</font>";
	}



/* Posting Section End  */





/*
	if($UpdateDatabase){
		if($strImage != "") {}


		mysqli_close($conn);
		//echo "Updated the list successfully.<br /><br />";
		header('Location: allInfoUpdate.php?updateid='.$_SESSION['UpdateID'].'&status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	} */
?>