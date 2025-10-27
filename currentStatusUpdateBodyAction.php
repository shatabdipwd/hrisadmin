<?php	include_once("common/header.php");

	$iJobStatusID	= $_POST['cboJobStatusID'];
	$strRemarks		= fFormatString($_POST['txtRemarks']);

	if($_POST['txtStatusDate'] == "" || $_POST['txtStatusDate'] == "00-00-0000") {
		//$strStatusDate = "0000-00-00";
		$strStatusDate = date('Y-m-d');
	}
	else {
		$strStatusDate	= $_POST['txtStatusDate'];

		$strDate	= substr($strStatusDate, 0, 2);
		$strMonth	= substr($strStatusDate, 3, 2);
		$strYear	= substr($strStatusDate, 6,4);
		$strStatusDate = $strYear."-".$strMonth."-".$strDate;
	}
	


	$queryUpdate = "CALL spUpdEmpStatus(".$iJobStatusID.", '".$strStatusDate."', '".$strRemarks."', ".$_SESSION['UpdateID'].")";
	

	
	
		
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));

	if($UpdateDatabase){
		mysqli_close($conn);
		header('Location: currentStatusUpdate.php?updateid='.$_SESSION['UpdateID'].'&status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Status was not updated.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>