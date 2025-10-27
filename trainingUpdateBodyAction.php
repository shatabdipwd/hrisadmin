<?php	include_once("common/header.php");

	if(($_POST['txtDateFrom'] == "") || ($_POST['txtDateFrom'] == "--")) {
		$strDateFrom = "0000-00-00";
	}
	else {
		$strDateFrom	= $_POST['txtDateFrom'];

		$strDate	= substr($strDateFrom, 0, 2);
		$strMonth	= substr($strDateFrom, 3, 2);
		$strYear	= substr($strDateFrom, 6, 4);
		$strDateFrom = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtDateTo'] == "") || ($_POST['txtDateTo'] == "--")) {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];

		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo	= $strYear."-".$strMonth."-".$strDate;
	}


	$strTrainingTitle	= fFormatString($_POST['txtTrainingTitle']);
	$strInstituteName	= fFormatString($_POST['txtInstituteName']);
	$strCountryID		= $_POST['cboCountry'];
	$iTrainingTopic		= $_POST['cboTrainingTopic'];
	$strGrade			= fFormatString($_POST['txtGrade']);
	$iSponsor			= $_POST['cboSponsor'];


	$queryUpdate = "UPDATE hrtraining
						SET TrainingTitle	= '".$strTrainingTitle."',
						InstitutionName		= '".$strInstituteName."',
						CountryID			= ".$strCountryID.",
						TopicID				= ".$iTrainingTopic.",
						Grade				= '".$strGrade."',
						FromDate			= '".$strDateFrom."',
						ToDate				= '".$strDateTo."',
						SponsorID			= ".$iSponsor."
					WHERE
						TrainingID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: trainingUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>