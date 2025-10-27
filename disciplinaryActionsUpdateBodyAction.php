<?php	include_once("common/header.php");

	if(($_POST['txtDateOffence'] == "") || ($_POST['txtDateOffence'] == "--")) {
		$strDateOffence = "0000-00-00";
	}
	else {
		$strDateOffence	= $_POST['txtDateOffence'];

		$strDate	= substr($strDateOffence, 0, 2);
		$strMonth	= substr($strDateOffence, 3, 2);
		$strYear	= substr($strDateOffence, 6, 4);
		$strDateOffence = $strYear."-".$strMonth."-".$strDate;
	}


	if($_POST['chkDisciplinaryCaseFiled'] == 'on') { $iDisciplinaryCaseFiled = 1; } else {$iDisciplinaryCaseFiled = 0;}
	if($_POST['chkProceedingDrawn'] == 'on') { $iProceedingDrawn = 1; } else {$iProceedingDrawn = 0;}
	$strNatureOfOffence		= fFormatString($_POST['txtNatureOfOffence']);
	$strPunishment			= fFormatString($_POST['txtPunishment']);
	$strRemarks				= fFormatString($_POST['txtRemarks']);



	$queryUpdate = "UPDATE hrdisciplinaryaction
						SET
						DisciplinaryCaseFiled	= ".$iDisciplinaryCaseFiled.",
						ProceedingDrawn			= ".$iProceedingDrawn.",
						NatureOfOffence			= '".$strNatureOfOffence."',
						Punished				= '".$strPunishment."',
						PunishedDate			= '".$strDateOffence."',
						Remarks					= '".$strRemarks."'
					WHERE
						DisciplinaryActionID=".$_SESSION['UpdateID'];
	$UpdateDatabase = mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));
	//echo $queryUpdate."<br />";



	if($UpdateDatabase) {
		mysqli_close($conn);
		echo "Updated the list successfully.<br /><br />";
		header('Location: disciplinaryActions.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>