<?php	include_once("common/header.php");

	$strDegreeID		= $_POST['cboDegree'];
	$strSubjectID		= $_POST['cboSubject'];
	$strNameOfInstitute	= fFormatString($_POST['txtNameOfInstitute']);
	$strPassingYear		= fFormatString($_POST['txtPassingYear']);
	$strResult			= fFormatString($_POST['txtResult']);
	$strCountryID		= $_POST['cboCountry'];
	$strDistinction		= fFormatString($_POST['txtDistinction']);



	$queryInsert = "INSERT INTO hreducation (
						EmpID, DegreeID, MajorID,
						Institution, PassingYr, DivCGPA,
						CountryID, Distinction)
					VALUES (".$_SESSION['sessEmpID'].", ".$strDegreeID.", ".$strSubjectID.", 
							'".$strNameOfInstitute."', '".$strPassingYear."', '".$strResult."', 
							".$strCountryID.", '".$strDistinction."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: education.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>