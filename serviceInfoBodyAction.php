<?php	include_once("common/header.php");

	if(($_POST['txtGovtServiceAdhoc'] == "") || ($_POST['txtGovtServiceAdhoc'] == "--")) {
		$strGovtServiceAdhoc = "0000-00-00";
	}
	else {
		$strGovtServiceAdhoc	= $_POST['txtGovtServiceAdhoc'];

		$strDate	= substr($strGovtServiceAdhoc, 0, 2);
		$strMonth	= substr($strGovtServiceAdhoc, 3, 2);
		$strYear	= substr($strGovtServiceAdhoc, 6,4);
		$strGovtServiceAdhoc = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtGovtServicePSC'] == "") || ($_POST['txtGovtServicePSC'] == "--")) {
		$strGovtServicePSC = "0000-00-00";
	}
	else {
		$strGovtServicePSC	= $_POST['txtGovtServicePSC'];

		$strDate	= substr($strGovtServicePSC, 0, 2);
		$strMonth	= substr($strGovtServicePSC, 3, 2);
		$strYear	= substr($strGovtServicePSC, 6,4);
		$strGovtServicePSC	= $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtWorkCharge'] == "") || ($_POST['txtWorkCharge'] == "--")) {
		$strWorkCharge = "0000-00-00";
	}
	else {
		$strWorkCharge	= $_POST['txtWorkCharge'];

		$strDate	= substr($strWorkCharge, 0, 2);
		$strMonth	= substr($strWorkCharge, 3, 2);
		$strYear	= substr($strWorkCharge, 6,4);
		$strWorkCharge = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtGazetted'] == "") || ($_POST['txtGazetted'] == "--")) {
		$strGazetted = "0000-00-00";
	}
	else {
		$strGazetted	= $_POST['txtGazetted'];

		$strDate	= substr($strGazetted, 0, 2);
		$strMonth	= substr($strGazetted, 3, 2);
		$strYear	= substr($strGazetted, 6,4);
		$strGazetted	= $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtEncadrement'] == "") || ($_POST['txtEncadrement'] == "--")) {
		$strEncadrement = "0000-00-00";
	}
	else {
		$strEncadrement	= $_POST['txtEncadrement'];

		$strDate	= substr($strEncadrement, 0, 2);
		$strMonth	= substr($strEncadrement, 3, 2);
		$strYear	= substr($strEncadrement, 6,4);
		$strEncadrement = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtNationalSeniority'] == "") || ($_POST['txtNationalSeniority'] == "--")) {
		$strNationalSeniority = "0000-00-00";
	}
	else {
		$strNationalSeniority	= $_POST['txtNationalSeniority'];

		$strDate	= substr($strNationalSeniority, 0, 2);
		$strMonth	= substr($strNationalSeniority, 3, 2);
		$strYear	= substr($strNationalSeniority, 6,4);
		$strNationalSeniority	= $strYear."-".$strMonth."-".$strDate;
	}


	$strRecruitementMemoNo		= fFormatString($_POST['txtRecruitementMemoNo']);
	if(($_POST['txtRecruitementDate'] == "") || ($_POST['txtRecruitementDate'] == "--")) {
		$strRecruitementDate = "0000-00-00";
	}
	else {
		$strRecruitementDate	= $_POST['txtRecruitementDate'];

		$strDate	= substr($strRecruitementDate, 0, 2);
		$strMonth	= substr($strRecruitementDate, 3, 2);
		$strYear	= substr($strRecruitementDate, 6,4);
		$strRecruitementDate	= $strYear."-".$strMonth."-".$strDate;
	}


	$strConfMemoNo		= fFormatString($_POST['txtConfMemoNo']);
	if(($_POST['txtConfDate'] == "") || ($_POST['txtConfDate'] == "--")) {
		$strConfDate = "0000-00-00";
	}
	else {
		$strConfDate	= $_POST['txtConfDate'];

		$strDate	= substr($strConfDate, 0, 2);
		$strMonth	= substr($strConfDate, 3, 2);
		$strYear	= substr($strConfDate, 6,4);
		$strConfDate	= $strYear."-".$strMonth."-".$strDate;
	}
	if($_POST['chkConfExempted'] == 'on') { $iConfExemptedID = 1; } else {$iConfExemptedID = 0;}




	$strSelGrade1MemoNo	= fFormatString($_POST['txtSelGrade1MemoNo']);
	if(($_POST['txtSelGrade1Date'] == "") || ($_POST['txtSelGrade1Date'] == "--")) {
		$strSelGrade1Date = "0000-00-00";
	}
	else {
		$strSelGrade1Date	= $_POST['txtSelGrade1Date'];

		$strDate	= substr($strSelGrade1Date, 0, 2);
		$strMonth	= substr($strSelGrade1Date, 3, 2);
		$strYear	= substr($strSelGrade1Date, 6,4);
		$strSelGrade1Date	= $strYear."-".$strMonth."-".$strDate;
	}
	if($_POST['chkSelGrade1Exempted'] == 'on') { $iSelGrade1ExemptedID = 1; } else {$iSelGrade1ExemptedID = 0;}




	$strSeniorScaleMemoNo	= fFormatString($_POST['txtSeniorScaleMemoNo']);
	if(($_POST['txtSeniorScaleMemoNoDate'] == "") || ($_POST['txtSeniorScaleMemoNoDate'] == "--")) {
		$strSeniorScaleMemoNoDate = "0000-00-00";
	}
	else {
		$strSeniorScaleMemoNoDate	= $_POST['txtSeniorScaleMemoNoDate'];

		$strDate	= substr($strSeniorScaleMemoNoDate, 0, 2);
		$strMonth	= substr($strSeniorScaleMemoNoDate, 3, 2);
		$strYear	= substr($strSeniorScaleMemoNoDate, 6,4);
		$strSeniorScaleMemoNoDate	= $strYear."-".$strMonth."-".$strDate;
	}
	if($_POST['chkSeniorScaleExempted'] == 'on') { $iSeniorScaleExemptedID = 1; } else {$iSeniorScaleExemptedID = 0;}



	$strSelGrade2MemoNo	= fFormatString($_POST['txtSelGrade2MemoNo']);
	if(($_POST['txtSelGrade2Date'] == "") || ($_POST['txtSelGrade2Date'] == "--")) {
		$strSelGrade2Date = "0000-00-00";
	}
	else {
		$strSelGrade2Date	= $_POST['txtSelGrade2Date'];

		$strDate	= substr($strSelGrade2Date, 0, 2);
		$strMonth	= substr($strSelGrade2Date, 3, 2);
		$strYear	= substr($strSelGrade2Date, 6,4);
		$strSelGrade2Date	= $strYear."-".$strMonth."-".$strDate;
	}
	if($_POST['chkSelGrade2Exempted'] == 'on') { $iSelGrade2ExemptedID = 1; } else {$iSelGrade2ExemptedID = 0;}




	$strCadreName				= fFormatString($_POST['txtCadreName']);
	$strEmpClassID				= $_POST['cboEmpClass'];
	$strBSCBatchID				= $_POST['cboBSCBatch'];
	$strCurrentDesignationID	= $_POST['cboCurrentDesignation'];
	$strEntryDesignationID		= $_POST['cboEntryDesignation'];
	$strPayScaleID				= $_POST['cboPayScale'];
	$strGrade					= fFormatString($_POST['txtGrade']);
	$strSponsor					= fFormatString($_POST['txtSponsor']);


	$queryInsert = "INSERT INTO hrofficial (
						EmpID, CadreName, ClassID, 
						BCSBatch, CurrentDesignationID, EntryDesignationID, 
						EntryPayScaleID, GovtServiceAdhoc, GovtServicePSC, 
						WorkCharge, Gazetted, Encadrement, 
						NationalSeniority, RecruitementMemoNo, RecruitementMemoDate, 
						ConfMemoNo, ConfDate, ConfExempted, 
						SelGrade1MemoNo, SelGrade1Date, SelGrade1Exempted, 
						SeniorScaleMemoNo, SeniorScaleDate, SeniorScaleExempted, 
						SelGrade2MemoNo, SelGrade2Date, SelGrade2Exempted)
					VALUES (".$_SESSION['sessEmpID'].", '".$strCadreName."', ".$strEmpClassID.",
						".$strBSCBatchID.", ".$strCurrentDesignationID.", ".$strEntryDesignationID.", 
						".$strPayScaleID.", '".$strGovtServiceAdhoc."', '".$strGovtServicePSC."', 
						'".$strWorkCharge."', '".$strGazetted."', '".$strEncadrement."', 
						'".$strNationalSeniority."', '".$strRecruitementMemoNo."', '".$strRecruitementDate."', 
						'".$strConfMemoNo."', '".$strConfDate."', ".$iConfExemptedID.", 
						'".$strSelGrade1MemoNo."', '".$strSelGrade1Date."', ".$iSelGrade1ExemptedID.", 

						'".$strSeniorScaleMemoNo."', '".$strSeniorScaleMemoNoDate."', ".$iSeniorScaleExemptedID.", 
						'".$strSelGrade2MemoNo."', '".$strSelGrade2Date."', ".$iSelGrade2ExemptedID.")";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: serviceInfo.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>