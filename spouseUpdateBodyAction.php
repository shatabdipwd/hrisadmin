<?php	include_once("common/header.php");


	$strSpouseName		= fFormatString($_POST['txtSpouseName']);
	$strDistrictID		= $_POST['cboDistrict'];
	$strProfession		= fFormatString($_POST['txtProfession']);
	$strDesignation		= fFormatString($_POST['txtDesignation']);
	$strOrganization	= fFormatString($_POST['txtOrganization']);
	$strLocation		= fFormatString($_POST['txtLocation']);
	$strRemarks			= fFormatString($_POST['txtRemarks']);


	$queryCheckSpouse = "SELECT * FROM hrspouse WHERE EmpID=".$_SESSION['UpdateID'];
	$resultCheckSpouse = mysqli_query($conn, $queryCheckSpouse) or die(mysqli_error($conn));
	
	if(mysqli_num_rows($resultCheckSpouse) > 0 ) {
		$queryUpdate = "UPDATE hrspouse
						SET SpouseName	= '".$strSpouseName."',
						DistrictID		= ".$strDistrictID.",
						Profession		= '".$strProfession."',
						Designation		= '".$strDesignation."',
						Organization	= '".$strOrganization."',
						Location		= '".$strLocation."',
						Remarks			= '".$strRemarks."'
					WHERE
						EmpID=".$_SESSION['UpdateID'];
	} else {
		$queryUpdate = "INSERT INTO hrspouse (
						EmpID, SpouseName, DistrictID,
						Profession, Designation, Organization, 
						Location, Remarks)
					VALUES (".$_SESSION['UpdateID'].", '".$strSpouseName."', ".$strDistrictID.", 
								'".$strProfession."', '".$strDesignation."', '".$strOrganization."', 
								'".$strLocation."', '".$strRemarks."')";
	} 

	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: spouseUpdate.php?updateid='.$_SESSION['UpdateID'].'&status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>