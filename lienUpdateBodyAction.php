<?php	include_once("common/header.php");

	if(($_POST['txtDateFrom'] == "") || ($_POST['txtDateFrom'] == "--")) {
		$strDateFrom = "0000-00-00";
	}
	else {
		$strDateFrom	= $_POST['txtDateFrom'];

		$strDate	= substr($strDateFrom, 0, 2);
		$strMonth	= substr($strDateFrom, 3, 2);
		$strYear	= substr($strDateFrom, 6,4);
		$strDateFrom = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtDateTo'] == "") || ($_POST['txtDateTo'] == "--")) {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];

		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo = $strYear."-".$strMonth."-".$strDate;
	}


	$strPosition		= fFormatString($_POST['txtPosition']);
	$strOrganization	= fFormatString($_POST['txtOrganization']);
	$strAddress			= fFormatString($_POST['txtAddress']);
	$strCountryID		= fFormatString($_POST['cboCountry']);
	$strRemarks			= fFormatString($_POST['txtRemarks']);


	$queryUpdate = "CALL spUpdLien (".$_SESSION['sessEmpID'].", '".$strPosition."', '".$strOrganization."',
						'".$strAddress."', ".$strCountryID.", '".$strDateFrom."',
						'".$strDateTo."', '".$strRemarks."', ".$_SESSION['UpdateID'].")";


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: lienUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>