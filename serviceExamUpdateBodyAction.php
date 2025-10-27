<?php	include_once("common/header.php");

	$strExaminationID	= $_POST['cboExamination'];
	$strGazetMemoNo		= fFormatString($_POST['txtGazetMemoNo']);
	if(($_POST['txtGazetDate'] == "") || ($_POST['txtGazetDate'] == "--")) {
		$strGazetDate = "0000-00-00";
	} else {
		$strGazetDate	= $_POST['txtGazetDate'];

		$strDate	= substr($strGazetDate, 0, 2);
		$strMonth	= substr($strGazetDate, 3, 2);
		$strYear	= substr($strGazetDate, 6, 4);
		$strGazetDate = $strYear."-".$strMonth."-".$strDate;
	}
	$strExempMemoNo	= fFormatString($_POST['txtExempMemoNo']);

	if(($_POST['txtExempDate'] == "") || ($_POST['txtExempDate'] == "--")) {
		$strExempDate = "0000-00-00";
	} else {
		$strExempDate	= $_POST['txtExempDate'];

		$strDate	= substr($strExempDate, 0, 2);
		$strMonth	= substr($strExempDate, 3, 2);
		$strYear	= substr($strExempDate, 6, 4);
		$strExempDate	= $strYear."-".$strMonth."-".$strDate;
	}
	$strRemark			= fFormatString($_POST['txtRemark']);


	$queryUpdate = "UPDATE hrserviceexam
						SET ExamID		= ".$strExaminationID.",
						GazetMemoNo		= '".$strGazetMemoNo."',
						GazetDate		= '".$strGazetDate."',
						ExempMemoNo		= '".$strExempMemoNo."',
						ExempDate		= '".$strExempDate."',
						Remark			= '".$strRemark."'
					WHERE
						ServiceExamID=".$_SESSION['UpdateID'];


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: serviceExamUpdate.php?status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>