<?php	include_once("common/header.php");

	if(($_POST['txtDateOfBirth'] == "") || ($_POST['txtDateOfBirth'] == "--")) {
		$strDateOfBirth = "0000-00-00";
	}
	else {
		$strDateOfBirth	= $_POST['txtDateOfBirth'];

		$strDate	= substr($strDateOfBirth, 0, 2);
		$strMonth	= substr($strDateOfBirth, 3, 2);
		$strYear	= substr($strDateOfBirth, 6,4);
		$strDateOfBirth = $strYear."-".$strMonth."-".$strDate;
	}
	
	//echo $_POST['cboEmpClass'];
	

	$query1="SELECT hrpersonnel.GradationNo AS sEmpID 
				FROM hrpersonnel 
				INNER JOIN hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
				WHERE hrofficial.ClassID=".$_POST['cboEmpClass']."
				Order by OrderID DESC Limit 1";
	$strEmpID1 = mysqli_query($conn, $query1);
	$rsEmpID1 = mysqli_fetch_array($strEmpID1);
	$string1=substr($rsEmpID1['sEmpID'],0,3);
	$string2=substr($rsEmpID1['sEmpID'],3)+1;
	$string3=$string1.$string2;
	

	//$strGradationNo		= fFormatString($_POST['txtGradationNo']);
	$strGradationNo		= $string3;
	$OrderID = $string2;
	$ce	= 0;
	$strFullName		= fFormatString($_POST['txtFullName']);
	$strFatherName		= fFormatString($_POST['txtFatherName']);
	$strFullNameBn		= fFormatString($_POST['txtFullNameBn']);
	$strMotherName		= fFormatString($_POST['txtMotherName']);
	$strNationalID		= fFormatString($_POST['txtNationalID']);

	$strDistrictID		= $_POST['cboDistrict'];
	$strGenderID		= $_POST['cboGender'];
	$strReligionID		= $_POST['cboReligion'];
	$strMaritalStatusID	= $_POST['cboMaritalStatus'];
	$strBloodGroupID	= $_POST['cboBloodGroup'];
	$strPhoneResidence	= fFormatString($_POST['txtPhoneResidence']);
	$strPhoneMobile		= fFormatString($_POST['txtPhoneMobile']);
	$strImage			= $_FILES['txtImage']['name'];
	$strEmail			= fFormatString($_POST['txtEmail']);
	$strOffEmail			= fFormatString($_POST['txtOffEmail']);
	$strTaxID			= fFormatString($_POST['txtTaxID']);
	if($_POST['rdoGovtAccomodation'] == "on") { $strGovtAccomodation = 1; } else { $strGovtAccomodation = 0; }
	if($_POST['rdoFreedomFighter'] == "on") { $strFreedomFighter = 1; } else { $strFreedomFighter = 0; }
	if($_POST['rdoChildFreedomFighter'] == "on") { $strChildFreedomFighter = 1; } else { $strChildFreedomFighter = 0; }
	if($_POST['rdoGrandchildFreedomFighter'] == "on") { $strGrandchildFreedomFighter = 1; } else { $strGrandchildFreedomFighter = 0; }

	$strPresentAddress	= fFormatString($_POST['txtPresentAddress']);
	$strPresentThana	= fFormatString($_POST['txtPresentThana']);
	$strPresentDistrictID = $_POST['cboPresentDistrict'];

	$strPermanentAddress= fFormatString($_POST['txtPermanentAddress']);
	$strPermanentPO		= fFormatString($_POST['txtPermanentPO']);
	$strPermanentThana	= fFormatString($_POST['txtPermanentThana']);
	$strPermanentDistrictID		= $_POST['cboPermanentDistrict'];


	$queryInsert = "INSERT INTO hrpersonnel (
						GradationNo, ce, FullName, FullNameBn, FatherName, 
						MotherName, NationalID, DOB, 
						DistrictID, SexID, ReligionID, 
						MaritalStatusID, BloodGroupID,ImagePath,OrderID)
					VALUES ('".$strGradationNo."', '".$ce."', '".$strFullName."', '".$strFullNameBn."', '".$strFatherName."', 
						'".$strMotherName."', '".$strNationalID."', '".$strDateOfBirth."', 
						".$strDistrictID.", ".$strGenderID.", ".$strReligionID.", 
						".$strMaritalStatusID.", ".$strBloodGroupID.", '".$strImage."', ".$OrderID.")";

	//echo $queryInsert."<br />";

	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));

	$strEmpClassID				= $_POST['cboEmpClass'];
	$strEmpGradeID				= $_POST['cboEmpGradeID'];
	$strCurrentDesignationID	= $_POST['cboCurrentDesignation'];
	$strEntryDesignationID		= $_POST['cboEntryDesignation'];
	$strPayScaleID				= $_POST['cboPayScale'];
	$strTypeID       		= $_POST['cboEmpTypeID'];
	

	if($InsertIntoDatabase){
		$strEmpID = mysqli_query($conn, "SELECT MAX(EmpID) AS sEmpID FROM hrpersonnel");
		$rsEmpID = mysqli_fetch_array($strEmpID);

		$sqlOfficial = "INSERT INTO hrofficial (EmpID,ClassID,GradeID,TypeID,EntryDesignationID,CurrentDesignationID, EntryPayScaleID) 
						VALUES(".$rsEmpID['sEmpID'].",".$strEmpClassID.",".$strEmpGradeID.",".$strTypeID.",".$strEntryDesignationID.",".$strCurrentDesignationID.",".$strPayScaleID.")";
		mysqli_query($conn, $sqlOfficial) or die(mysqli_error($conn));
		
		
		$sqlrequest="INSERT INTO hruserrequest(EmpID, OfficeID)
					 Values(".$rsEmpID['sEmpID'].",".$_POST['OfficeID'].")";
		$resultrequest=mysqli_query($conn, $sqlrequest) or die(mysqli_error($conn));
		


		if($strImage != "") {
			$Upload= "images/PP/";
			if (move_uploaded_file($_FILES['txtImage']['tmp_name'], $Upload.$_FILES['txtImage']['name'])) {
				print "<b><font color=blue>File was successfully uploaded.</font></b><br />";
				//--------------------------------------------------------------
				// Renaming the uploaded file
				$strExtension = pathinfo($Upload.$strImage);
				$strNewName = $_SESSION['sessEmpID'].date("YmdH").".".$strExtension['extension'];

				$dir = opendir($Upload);
				while ($f = readdir($dir)) {
					if ($f==$strImage) {
						rename($Upload.$f, $Upload.$strNewName);
					}
				}

				//Update the new uploaded file name information into the database
				$queryUpdate = "UPDATE hrpersonnel SET ImagePath='".$strNewName."' WHERE EmpID=".$_SESSION['sessEmpID'];
				mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));

				closedir($dir);
				//--------------------------------------------------------------
			} else {
				echo mysqli_error($conn);
				print "<br /><b><font color=red>Unable to upload the file!  Here's some debugging info:</font></b>\n";
				print_r($_FILES);
			}
		}


		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: employeeApproval.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>