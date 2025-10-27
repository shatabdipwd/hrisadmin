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



	$queryUpdate = "UPDATE hrhonours
						SET HonoursTitle	= '".$strHonour."',
						Institute			= '".$strInstitution."',
						HonoursDate			= '".$strHonoursDate."',
						Ground				= '".$strGround."'
					WHERE
						HonoursID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: honoursUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>