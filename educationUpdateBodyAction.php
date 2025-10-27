<?php	include_once("common/header.php");

	$strDegreeID		= $_POST['cboDegree'];
	$strSubjectID		= $_POST['cboSubject'];
	$strNameOfInstitute	= fFormatString($_POST['txtNameOfInstitute']);
	$strPassingYear		= fFormatString($_POST['txtPassingYear']);
	$strResult			= fFormatString($_POST['txtResult']);
	$strCountryID		= $_POST['cboCountry'];
	$strDistinction		= fFormatString($_POST['txtDistinction']);


	$queryUpdate = "UPDATE hreducation
						SET DegreeID = ".$strDegreeID.",
						MajorID = ".$strSubjectID.",
						Institution = '".$strNameOfInstitute."',
						PassingYr = '".$strPassingYear."',
						DivCGPA = '".$strResult."',
						CountryID = ".$strCountryID.",
						Distinction = '".$strDistinction."'
					WHERE
						EducationID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: educationUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>