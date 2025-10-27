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

	$strGradationNo		= fFormatString($_POST['txtGradationNo']);
	$OrderID		= fFormatString($_POST['OrderID']);
	$ce		= fFormatString($_POST['ce']);
	$strFullName		= fFormatString($_POST['txtFullName']);
	$strFullNameBn		= fFormatString($_POST['txtFullNameBn']);
	$strFatherName		= fFormatString($_POST['txtFatherName']);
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
						MaritalStatusID, BloodGroupID, PhoneRes, 
						PhoneMobile, Email, OffEmail, TaxID, 
						AddressPresent, PreThana, PreDistrictID, 
						AddressPermanent, PerPO, PerThana, PerDistrictID, 
						GovtAccomodation, FreedomFighter, ChildFreedomFighter, GrandchildFreedomFighter,OrderID)
					VALUES ('".$strGradationNo."', '".$ce."', '".$strFullName."', '".$strFullNameBn."', '".$strFatherName."', 
						'".$strMotherName."', '".$strNationalID."', '".$strDateOfBirth."', 
						".$strDistrictID.", ".$strGenderID.", ".$strReligionID.", 
						".$strMaritalStatusID.", ".$strBloodGroupID.", '".$strPhoneResidence."', 
						'".$strPhoneMobile."', '".$strEmail."', '".$strOffEmail."', '".$strTaxID."', 
						'".$strPresentAddress."', '".$strPresentThana."', ".$strPresentDistrictID.", 
						'".$strPermanentAddress."', '".$strPermanentPO."', '".$strPermanentThana."', ".$strPermanentDistrictID.", 
						".$strGovtAccomodation.", ".$strFreedomFighter.", ".$strChildFreedomFighter.", ".$strGrandchildFreedomFighter.", ".$OrderID.")";
						

	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		$strEmpID = mysqli_query($conn, "SELECT MAX(EmpID) AS sEmpID FROM hrpersonnel");
		$rsEmpID = mysqli_fetch_array($strEmpID);
		$_SESSION['sessEmpID'] = $rsEmpID['sEmpID'];
		$_SESSION['sessGradationNo'] = $strGradationNo;
		$_SESSION['sessFullName'] = $strFullName;

		$sqlOfficial = "INSERT INTO hrofficial (EmpID) VALUES(".$rsEmpID['sEmpID'].")";
		mysqli_query($conn, $sqlOfficial) or die(mysqli_error($conn));


		if($strImage != "") {
			$imageName1 = $_FILES['txtImage']['name'];
			$fileExt1 = explode('.', $imageName1);
			$fileActualExt1 = strtolower(end($fileExt1));
			$allowed = array('png','jpeg','jpg');
			if (in_array($fileActualExt1, $allowed)) {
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
			else {
				echo mysqli_error($conn);
				print "<br /><b><font color=red>Unable to upload the file!  File Format is not matching:</font></b>\n";
				print_r($_FILES);
			}
		}


		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: generalInfo.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>