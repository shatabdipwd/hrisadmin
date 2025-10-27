<?php	include_once("common/header.php");

	$strYearsACRNotSubmitted = fFormatString($_POST['txtYearsACRNotSubmitted']);

	$queryInsert = "INSERT INTO hracrhistory (EmpID, YearACRNotSubmitted)
					VALUES (".$_SESSION['sessEmpID'].", ".$strYearsACRNotSubmitted.")";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: acrHistory.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>