<?php	include_once("common/header.php");

	$strSpouseName		= fFormatString($_POST['txtSpouseName']);
	$strDistrictID		= $_POST['cboDistrict'];
	$strProfession		= fFormatString($_POST['txtProfession']);
	$strDesignation		= fFormatString($_POST['txtDesignation']);
	$strOrganization	= fFormatString($_POST['txtOrganization']);
	$strLocation		= fFormatString($_POST['txtLocation']);
	$strRemarks			= fFormatString($_POST['txtRemarks']);



	$queryInsert = "INSERT INTO hrspouse (
						EmpID, SpouseName, DistrictID,
						Profession, Designation, Organization, 
						Location, Remarks)
					VALUES (".$_SESSION['sessEmpID'].", '".$strSpouseName."', ".$strDistrictID.", 
								'".$strProfession."', '".$strDesignation."', '".$strOrganization."', 
								'".$strLocation."', '".$strRemarks."')";

	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: spouse.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>