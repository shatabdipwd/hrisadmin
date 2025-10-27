<?php	include_once("common/header.php");

	$strLanguageID	= $_POST['cboLanguage'];
	if($_POST['chkRead'] == 'on') { $strReadID = 1; } else {$strReadID = 0;}
	if($_POST['chkWrite'] == 'on') { $strWriteID = 1; } else {$strWriteID = 0;}
	if($_POST['chkSpeak'] == 'on') { $strSpeakID = 1; } else {$strSpeakID = 0;}


	$queryUpdate = "UPDATE hrlanguage
						SET LanguageID = ".$strLanguageID.",
						LRead = ".$strReadID.",
						LWrite = ".$strWriteID.",
						LSpeak=".$strSpeakID."
					WHERE
						EmpLanguageID=".$_SESSION['UpdateID'];

	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));

	if($UpdateDatabase) {
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: languageUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>