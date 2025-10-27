<?php	include_once("common/header.php");

	if(($_POST['txtDateFrom'] == "") || ($_POST['txtDateFrom'] == "--")) {
		$strFromDate = "0000-00-00";
	}
	else {
		$strFromDate	= $_POST['txtDateFrom'];

		$strDate	= substr($strFromDate, 0, 2);
		$strMonth	= substr($strFromDate, 3, 2);
		$strYear	= substr($strFromDate, 6,4);
		$strFromDate = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtDateTo'] == "") || ($_POST['txtDateTo'] == "--")) {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];

		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo	= $strYear."-".$strMonth."-".$strDate;
	}

	$strLeaveTypeID	= fFormatString($_POST['cboLeaveType']);
	$strRemarks		= fFormatString($_POST['txtRemarks']);


	$queryUpdate = "UPDATE hrleavehistory
						SET LeaveTypeID	= ".$strLeaveTypeID.",
						FromDate		= '".$strFromDate."',
						ToDate			= '".$strDateTo."',
						Remarks			= '".$strRemarks."'
					WHERE
						LeaveHistoryID=".$_SESSION['UpdateID'];



	//echo $queryInsert."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: leaveUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>