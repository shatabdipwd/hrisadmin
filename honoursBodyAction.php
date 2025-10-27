<?php	include_once("common/header.php");

	if(($_POST['txtHonoursDate'] == "") || ($_POST['txtHonoursDate'] == "--")) {
		$strHonoursDate = "0000-00-00";
	}
	else {
		$strHonoursDate	= $_POST['txtHonoursDate'];

		$strDate	= substr($strHonoursDate, 0, 2);
		$strMonth	= substr($strHonoursDate, 3, 2);
		$strYear	= substr($strHonoursDate, 6,4);
		$strHonoursDate = $strYear."-".$strMonth."-".$strDate;
	}


	$strHonour				= fFormatString($_POST['txtHonour']);
	$strInstitution			= fFormatString($_POST['txtInstitution']);
	$strGround				= fFormatString($_POST['txtGround']);



	$queryInsert = "INSERT INTO hrhonours (
						EmpID, HonoursTitle, Institute,
						HonoursDate, Ground)
					VALUES (".$_SESSION['sessEmpID'].", '".$strHonour."', '".$strInstitution."', 
							'".$strHonoursDate."', '".$strGround."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: honours.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>