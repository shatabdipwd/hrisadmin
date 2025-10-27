<?php	include_once("common/header.php");


	$strLanguageID	= $_POST['cboLanguage'];
	if($_POST['chkRead'] == 'on') { $strReadID = 1; } else {$strReadID = 0;}
	if($_POST['chkWrite'] == 'on') { $strWriteID = 1; } else {$strWriteID = 0;}
	if($_POST['chkSpeak'] == 'on') { $strSpeakID = 1; } else {$strSpeakID = 0;}


	$queryInsert = "INSERT INTO hrlanguage (EmpID, LanguageID, LRead, LWrite, LSpeak) 
					VALUES (".$_SESSION['sessEmpID'].", ".$strLanguageID.", ".$strReadID.", ".$strWriteID.", ".$strSpeakID.")";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: language.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>