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
	$ce		= fFormatString($_POST['ce']);
	$OrderID		= fFormatString($_POST['OrderID']);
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
	$strPermanentDistrictID	= $_POST['cboPermanentDistrict'];


	if($strImage != "") {
		$queryUpdate = "UPDATE hrpersonnel SET
							GradationNo		= '".$strGradationNo."',
							ce='".$ce."',
							OrderID='".$OrderID."',
							FullName		= '".$strFullName."',
							FullNameBn		= '".$strFullNameBn."',
							FatherName		= '".$strFatherName."',
							MotherName		= '".$strMotherName."',
							NationalID		= '".$strNationalID."',
							DOB				= '".$strDateOfBirth."',
							DistrictID		= ".$strDistrictID.",
							SexID			= ".$strGenderID.",
							ReligionID		= ".$strReligionID.",
							MaritalStatusID	= ".$strMaritalStatusID.",
							BloodGroupID	= ".$strBloodGroupID.",
							PhoneRes		= '".$strPhoneResidence."',
							PhoneMobile		= '".$strPhoneMobile."',
	
							AddressPresent	= '".$strPresentAddress."',
							PreThana		= '".$strPresentThana."',
							PreDistrictID	= ".$strPresentDistrictID.",
	
							AddressPermanent= '".$strPermanentAddress."',
							PerPO			= '".$strPermanentPO."',
							PerThana		= '".$strPermanentThana."',
							PerDistrictID	= ".$strPermanentDistrictID.",
	
							Email			= '".$strEmail."',
							OffEmail		= '".$strOffEmail."',
							TaxID			= '".$strTaxID."',
							GovtAccomodation= ".$strGovtAccomodation.",
							FreedomFighter	= ".$strFreedomFighter.",
							ChildFreedomFighter	= ".$strChildFreedomFighter.",
							GrandchildFreedomFighter = ".$strGrandchildFreedomFighter."
						WHERE
							EmpID=".$_SESSION['UpdateID'];
	} else {
		$queryUpdate = "UPDATE hrpersonnel SET
							GradationNo		= '".$strGradationNo."',
							ce='".$ce."',
							OrderID='".$OrderID."',
							FullName		= '".$strFullName."',
							FullNameBn		= '".$strFullNameBn."',
							FatherName		= '".$strFatherName."',
							MotherName		= '".$strMotherName."',
							NationalID		= '".$strNationalID."',
							DOB				= '".$strDateOfBirth."',
							DistrictID		= ".$strDistrictID.",
							SexID			= ".$strGenderID.",
							ReligionID		= ".$strReligionID.",
							MaritalStatusID	= ".$strMaritalStatusID.",
							BloodGroupID	= ".$strBloodGroupID.",
							PhoneRes		= '".$strPhoneResidence."',
							PhoneMobile		= '".$strPhoneMobile."',
	
							AddressPresent	= '".$strPresentAddress."',
							PreThana		= '".$strPresentThana."',
							PreDistrictID	= ".$strPresentDistrictID.",
	
							AddressPermanent= '".$strPermanentAddress."',
							PerPO			= '".$strPermanentPO."',
							PerThana		= '".$strPermanentThana."',
							PerDistrictID	= ".$strPermanentDistrictID.",
	
							Email			= '".$strEmail."',
							OffEmail		= '".$strOffEmail."',
							TaxID			= '".$strTaxID."',
							GovtAccomodation= ".$strGovtAccomodation.",
							FreedomFighter	= ".$strFreedomFighter.",
							ChildFreedomFighter	= ".$strChildFreedomFighter.",
							GrandchildFreedomFighter = ".$strGrandchildFreedomFighter."
						WHERE
							EmpID=".$_SESSION['UpdateID'];
	}


	//echo $queryUpdate."<br />";
	$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));


	if($UpdateDatabase){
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
				$strNewName = $_SESSION['UpdateID'].".".$strExtension['extension'];

				$dir = opendir($Upload);
				while ($f = readdir($dir)) {
					if ($f==$strImage) {
						rename($Upload.$f, $Upload.$strNewName);
					}
				}

				//Update the new uploaded file name information into the database
				$queryUpdate = "UPDATE hrpersonnel SET ImagePath='".$strNewName."' WHERE EmpID=".$_SESSION['UpdateID'];
				mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));
				//echo $queryUpdate."<br />";

				closedir($dir);
				//--------------------------------------------------------------
			} else {
				echo mysqli_error($connHR);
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
		//echo "Updated the list successfully.<br /><br />";
		header('Location: generalInfoUpdate.php?updateid='.$_SESSION['UpdateID'].'&status=1');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>