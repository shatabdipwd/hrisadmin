<?php	include_once("common/header.php");

	if(($_POST['txtQualificationDate'] == "") || ($_POST['txtQualificationDate'] == "--")) {
		$strQualificationDate = "0000-00-00";
	}
	else {
		$strQualificationDate	= $_POST['txtQualificationDate'];

		$strDate	= substr($strQualificationDate, 0, 2);
		$strMonth	= substr($strQualificationDate, 3, 2);
		$strYear	= substr($strQualificationDate, 6,4);
		$strQualificationDate = $strYear."-".$strMonth."-".$strDate;
	}

	$iAffiliation	= $_POST['cboAffiliation'];
	$strInstitution		= fFormatString($_POST['txtInstitution']);
	$strRemarks			= fFormatString($_POST['txtRemarks']);

	$queryInsert = "INSERT INTO hrqualification (
						EmpID, AffiliationID, Institute, 
						QualificationDate, Remarks)
					VALUES (".$_SESSION['sessEmpID'].", ".$iAffiliation.", '".$strInstitution."',
						 '".$strQualificationDate."', '".$strRemarks."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: qualification.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>