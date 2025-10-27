<?php	include_once("common/header.php");

	if($_GET['type']=='delete')
	{
		
	$queryUpdate = "DELETE FROM hracrhistory WHERE ACRHistoryID=".$_GET['updateid'];
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));
	header('Location: acrHistory.php?status=1');		exit();
	}
	
	$strYearsACRNotSubmitted = fFormatString($_POST['txtYearsACRNotSubmitted']);

	$queryUpdate = "UPDATE hracrhistory
						SET YearACRNotSubmitted	= ".$strYearsACRNotSubmitted."
					WHERE
						ACRHistoryID=".$_SESSION['UpdateID'];
	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: acrHistory.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>