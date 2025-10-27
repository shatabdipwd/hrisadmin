<?php	include_once("common/header.php");

	if(($_POST['txtPublicationDate'] == "") || ($_POST['txtPublicationDate'] == "--")) {
		$strPublicationDate = "0000-00-00";
	}
	else {
		$strPublicationDate	= $_POST['txtPublicationDate'];

		$strDate	= substr($strPublicationDate, 0, 2);
		$strMonth	= substr($strPublicationDate, 3, 2);
		$strYear	= substr($strPublicationDate, 6,4);
		$strPublicationDate = $strYear."-".$strMonth."-".$strDate;
	}

	$strPublicationType		= fFormatString($_POST['cboPublicationType']);
	$strTitle				= fFormatString($_POST['txtTitle']);
	$strDescription			= fFormatString($_POST['txtDescription']);


	$queryUpdate = "UPDATE hrpublication
						SET PublicationType	= ".$strPublicationType.",
						PublicationTitle	= '".$strTitle."',
						Description			= '".$strDescription."',
						PublicationDate		= '".$strPublicationDate."'
					WHERE
						PublicationID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: publicationsUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>