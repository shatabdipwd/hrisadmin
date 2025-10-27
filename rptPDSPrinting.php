<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Personal Data sheet</title>
<link rel="stylesheet" type="text/css" href="common/hr.css" />
</head>

<body>
<?php
	include_once("common/connection.php");
	if(isset($_REQUEST['rptid'])) {
		$iEmpID	= $_REQUEST['rptid'];
	} else {
		$iEmpID	= 0;
	}
?>

<?php
	$sqlPersonnel = "SELECT
		hrpersonnel.GradationNo,
		hrpersonnel.FullName,
		hrpersonnel.FatherName,
		hrpersonnel.MotherName,
		hrpersonnel.NationalID,
		hrpersonnel.DOB,
		hrtdistrict.DistrictName,
		hrtsex.SexName,
		hrtreligion.ReligionName,
		hrtmaritalstatus.MaritalStatusName,
		hrtbloodgroup.BloodGroupName,
		hrpersonnel.PhoneRes,
		hrpersonnel.PhoneMobile,
		hrpersonnel.ImagePath,
		hrpersonnel.AddressPresent,
		hrpersonnel.AddressPermanent,
		hrpersonnel.Email,
		hrpersonnel.TaxID
	FROM
		hrpersonnel
		Left Join hrtdistrict ON hrtdistrict.DistrictID = hrpersonnel.DistrictID
		Left Join hrtsex ON hrtsex.SexID = hrpersonnel.SexID
		Left Join hrtreligion ON hrtreligion.ReligionID = hrpersonnel.ReligionID
		Left Join hrtmaritalstatus ON hrtmaritalstatus.MaritalStatusID = hrpersonnel.MaritalStatusID
		Left Join hrtbloodgroup ON hrtbloodgroup.BloodGroupID = hrpersonnel.BloodGroupID
	WHERE hrpersonnel.EmpID=".$iEmpID;

	$resultPersonnel	= mysqli_query($conn, $sqlPersonnel);
	$rsPersonnel		= mysqli_fetch_array($resultPersonnel);
?>	
<!-- General Information Table-->
<table width="650" border="1" cellspacing="0" cellpadding="2">
  <tr>
    <td colspan="4">General Information</td>
  </tr>
  <tr>
    <td style="width:110px" class="ReportPDSBold">Gradation No.:</td>
    <td style="width:215px"><?php echo $rsPersonnel['GradationNo']; ?></td>
    <td style="width:85px">&nbsp;</td>
    <td rowspan="7" style="width:240px" align="right" valign="top">
	<?php if($rsPersonnel['ImagePath'] == "" ) { ?>
		<img src="images/PP/PP.gif" width="150px" height="130px" border="1px" title="Photograph" />
	<?php }else { ?>
		<img height="130px" src="images/PP/<?php echo $rsPersonnel['ImagePath']; ?>" border="1px" />
	<?php } ?>	
	</td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Full Name:</td>
    <td colspan="2"><?php echo $rsPersonnel['FullName']; ?></td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Father's Name:</td>
    <td colspan="2"><?php echo $rsPersonnel['FatherName']; ?></td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Mother's Name:</td>
    <td colspan="2"><?php echo $rsPersonnel['MotherName']; ?></td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Date of Birth:</td>
    <td><?php
			$strDateOfBirth = $rsPersonnel['DOB'];
			$strYear	= substr($strDateOfBirth, 0,4);
			$strMonth	= substr($strDateOfBirth, 5, 2);
			$strDate	= substr($strDateOfBirth, 8, 2);
			$strDateOfBirth = $strDate."-".$strMonth."-".$strYear;
			echo $strDateOfBirth;
		?>
	</td>
	<td>&nbsp;</td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Home District:</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
   <tr>
    <td class="ReportPDSBold">Blood Group:</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Gender:</td>
    <td>&nbsp;</td>
    <td class="ReportPDSBold">National ID:</td>
    <td><?php echo $rsPersonnel['NationalID']; ?></td>
  </tr>
  <tr>
    <td class="ReportPDSBold">Religion:</td>
    <td>&nbsp;</td>
    <td class="ReportPDSBold">Tax ID No.:</td>
    <td><?php echo $rsPersonnel['TaxID']; ?></td>
  </tr>
  <tr>
    <td class="ReportPDSBold">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="ReportPDSBold">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="ReportPDSBold">&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>


</body>
</html>
