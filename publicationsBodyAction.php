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

	$Upload= "document/publication/";
	if (move_uploaded_file($_FILES['publicationfile']['tmp_name'], 'document/publication/'.$_FILES['publicationfile']['name'])) {
		$pdf= $_FILES['publicationfile']['name'];
	}
	else 
	{
		$pdf= '';
	}
			
			
	$queryInsert = "INSERT INTO hrpublication (
						EmpID, PublicationType, PublicationTitle,
						Description, pdf, PublicationDate)
					VALUES (".$_SESSION['sessEmpID'].", '".$strPublicationType."', '".$strTitle."', 
							'".$strDescription."', '".$pdf."', '".$strPublicationDate."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: publications.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>