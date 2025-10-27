<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management :: Reports</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
</head>

<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:968px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>	
	<?php
	$sUName	= $_SESSION['sessUserName'];
	
	$sqlPersonnel 		= "SELECT EmpID FROM hrpersonnel WHERE hrpersonnel.GradationNo='".$sUName."'";
	$resultPersonnel	= mysqli_query($conn, $sqlPersonnel);
	$rsPersonnel		= mysqli_fetch_array($resultPersonnel);
	
	if(mysqli_num_rows($resultPersonnel) != 0)
	{
		$iEmpID				= $rsPersonnel['EmpID'];
	?>
<td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
	<tr height="35" class="pageHeading"><td align="center">Personnel Data Sheet</td></tr>
	
	<tr><td>
		<table align="left" cellpadding="0" cellspacing="0" border="0" style="width:810px">
		<tr bgcolor="#999999"><td colspan="7"><b><u>General Information</u>:</b></td></tr>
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
		
			<tr><td>
			<!-- Table 02 :: START -->
			<table align="left" cellpadding="0" cellspacing="0" border="0" width="900px">
			<tr><td valign="top" style="width:600px">
			<!-- Table 03 :: START -->
				<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
				<tr>
					<td style="width:115px">Gradation No.:</td>
					<td style="width:485px"><?php echo $rsPersonnel['GradationNo']; ?></td>
				</tr>
				<tr>
					<td>Full Name:</td>
					<td><?php echo $rsPersonnel['FullName']; ?></td>
				</tr>
				<tr>
					<td>Father's Name:</td>
					<td><?php echo $rsPersonnel['FatherName']; ?></td>
				</tr>
				<tr>
					<td>Mother's Name:</td>
					<td><?php echo $rsPersonnel['MotherName']; ?></td>
				</tr>
		
				<tr><td colspan="2">
					<!-- Innser Table :: START -->
					<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
					<tr>
						<td style="width:110px">National ID No.:</td>
						<td style="width:180px"><?php echo $rsPersonnel['NationalID']; ?></td>
						<td style="width:110px">Date of Birth:</td>
						<td style="width:180px">
						<?php
							$strDateOfBirth = $rsPersonnel['DOB'];
		
							$strYear	= substr($strDateOfBirth, 0,4);
							$strMonth	= substr($strDateOfBirth, 5, 2);
							$strDate	= substr($strDateOfBirth, 8, 2);
							$strDateOfBirth = $strDate."-".$strMonth."-".$strYear;

							echo $strDateOfBirth;
						?>
						</td>
					</tr>
					<tr>
						<td style="width:110px">Home District:</td>
						<td style="width:180px"><?php echo $rsPersonnel['DistrictName']; ?></td>
						<td>Gender:</td>
						<td><?php echo $rsPersonnel['SexName']; ?></td>
					</tr>
					<tr>
						<td>Religion:</td>
						<td><?php echo $rsPersonnel['ReligionName']; ?></td>
						<td>Marital Status:</td>
						<td><?php echo $rsPersonnel['MaritalStatusName']; ?></td>
					</tr>
					<tr>
						<td>Blood Group:</td>
						<td><?php echo $rsPersonnel['BloodGroupName']; ?></td>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
					</table>
					<!-- Innser Table :: END -->
				</td></tr>
				</table>
				<!-- Table 03 :: END -->
				</td>
				<td align="left" valign="top">
					<?php if($rsPersonnel['ImagePath'] == "" ) { ?>
					<img src="images/PP/PP.gif" width="150px" height="200px" border="1px" title="Photograph" />
					<?php }else { ?>
					<img src="images/PP/<?php echo $rsPersonnel['ImagePath']; ?>" width="150px" height="200px" border="1px" />
					<?php } ?>
				</td>
				</tr>

			</table>
			<!-- Table 02 :: END -->
			</td></tr>
		
			<tr><td>
			<!-- Table 04 :: START -->
			<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
					<tr>
						<td>Phone (Residence):</td>
						<td><?php echo $rsPersonnel['PhoneRes']; ?></td>
						<td>Phone (Mobile):</td>
						<td><?php echo $rsPersonnel['PhoneMobile']; ?></td>
					</tr>
				<tr>
					<td valign="top" style="width:115px">Present Address:</td>
					<td style="width:290px"><?php echo $rsPersonnel['AddressPresent']; ?></td>
					<td valign="top" style="width:115px">Permanent Address:</td>
					<td style="width:290px"><?php echo $rsPersonnel['AddressPermanent']; ?></td>
				</tr>
				<tr>
					<td>Email (personal):</td>
					<td><?php echo $rsPersonnel['Email']; ?></td>
					<td>Tax ID No.:</td>
					<td><?php echo $rsPersonnel['TaxID']; ?></td>
				</tr>
				<tr>
					<td>Govt. Accomodation:</td>
					<td><?php if ($rsPersonnel['GovtAccomodation'] == 1) { echo "Yes";} else {echo "No";} ?></td>
					<td>Freedom Fighter:</td>
					<td><?php if ($rsPersonnel['FreedomFighter'] == 1) { echo "Yes";} else { echo "No";} ?></td>
				</tr>
			</table>
			<!-- Table 04 :: END -->
			</td></tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
		<table align="left" cellpadding="0" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="7"><b><u>Official Information</u>:</b></td></tr>

		<?php
			$sqlOfficial	= "SELECT
					hrofficial.CadreName,
					hrtempclass.EmpClassName,
					hrofficial.BCSBatch,
					hrtdesignation.DesignationName AS EntryDesignation,
					hrtpayscale.PayScaleName,
					hrofficial.GovtServiceAdhoc,
					hrofficial.GovtServicePSC,
					hrofficial.WorkCharge,
					hrofficial.Gazetted,
					hrofficial.Encadrement,
					hrofficial.NationalSeniority,
					hrofficial.RecruitementMemoNo,
					hrofficial.RecruitementMemoDate,
					hrofficial.ConfMemoNo,
					hrofficial.ConfDate,
					hrofficial.ConfExempted,
					hrofficial.SelGrade1MemoNo,
					hrofficial.SelGrade1Date,
					hrofficial.SelGrade1Exempted,
					hrofficial.SeniorScaleMemoNo,
					hrofficial.SeniorScaleDate,
					hrofficial.SeniorScaleExempted,
					hrofficial.SelGrade2MemoNo,
					hrofficial.SelGrade2Date,
					hrofficial.SelGrade2Exempted
				FROM
					hrofficial
					Inner Join hrtempclass ON hrtempclass.EmpClassID = hrofficial.ClassID
					Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrofficial.EntryDesignationID
					Inner Join hrtpayscale ON hrtpayscale.PayScaleID = hrofficial.EntryPayScaleID

				WHERE hrofficial.EmpID=".$iEmpID;
			$resultOfficial	= mysqli_query($conn, $sqlOfficial);
			$rsOfficial		= mysqli_fetch_array($resultOfficial);
		?>
		
		
			<tr><td>
			<!-- Table 01 :: Start -->
			<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
				<tr>
					<td>Cadre Name:</td>
					<td><?php echo $rsOfficial['CadreName']; ?></td>
					<td>Class:</td>
					<td><?php echo $rsOfficial['EmpClassName']; ?></td>
				</tr>
				<tr>
					<td>BSC Batch:</td>
					<td><?php echo $rsOfficial['BCSBatch']; ?></td>
					<td>Entry Pay Scale:</td>
					<td><?php echo $rsOfficial['PayScaleName']; ?></td>
				</tr>
				<tr>
					<td>Entry Designation:</td>
					<td colspan="3"><?php echo $rsOfficial['EntryDesignation']; ?></td>
				</tr>
				<tr>
					<td bgcolor="#CCCCCC">Recruitment History</td>
					<td bgcolor="#CCCCCC">Date</td>
		<!---  ************************************** ----------->
					<td valign="top" rowspan="7" colspan="2">
					<!-- Table 03 :: Start -->
						<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:400px">
						<tr bgcolor="#CCCCCC">
							<td>Service History</td>
							<td>Memo No.</td>
							<td>Date</td>
							<td>Exempted</td>
						</tr>
						<tr>
							<td>1st Recruitement:</td>
							<td><?php echo $rsOfficial['RecruitementMemoNo']; ?></td>
							<td>
								<?php
									$strRecruitementMemoDate = $rsOfficial['RecruitementMemoDate'];
		
									$strYear	= substr($strRecruitementMemoDate, 0,4);
									$strMonth	= substr($strRecruitementMemoDate, 5, 2);
									$strDate	= substr($strRecruitementMemoDate, 8, 2);
									$strRecruitementMemoDate = $strDate."-".$strMonth."-".$strYear;

									echo $strRecruitementMemoDate;
								?>
							</td>
							<td align="center">&nbsp;</td>
						</tr>
						<tr>
							<td>Confirmation:</td>
							<td><?php echo $rsOfficial['ConfMemoNo']; ?></td>
							<td>
								<?php
									$strConfDate = $rsOfficial['ConfDate'];
		
									$strYear	= substr($strConfDate, 0,4);
									$strMonth	= substr($strConfDate, 5, 2);
									$strDate	= substr($strConfDate, 8, 2);
									$strConfDate = $strDate."-".$strMonth."-".$strYear;

									echo $strConfDate;
								?>
							</td>
							<td align="center"><?php if($rsOfficial['ConfExempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
						</tr>
						<tr>
							<td>Selection Grade 1:</td>
							<td><?php echo $rsOfficial['SelGrade1MemoNo']; ?></td>
							<td>
								<?php
									$strSelGrade1Date = $rsOfficial['SelGrade1Date'];
		
									$strYear	= substr($strSelGrade1Date, 0,4);
									$strMonth	= substr($strSelGrade1Date, 5, 2);
									$strDate	= substr($strSelGrade1Date, 8, 2);
									$strSelGrade1Date = $strDate."-".$strMonth."-".$strYear;

									echo $strSelGrade1Date;
								?>
							</td>
							<td align="center"><?php if($rsOfficial['SelGrade1Exempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
						</tr>
						<tr>
							<td>Senior Scale:</td>
							<td<?php echo $rsOfficial['SeniorScaleMemoNo']; ?>/td>
							<td>
								<?php
									$strSeniorScaleDate = $rsOfficial['SeniorScaleDate'];
		
									$strYear	= substr($strSeniorScaleDate, 0,4);
									$strMonth	= substr($strSeniorScaleDate, 5, 2);
									$strDate	= substr($strSeniorScaleDate, 8, 2);
									$strSeniorScaleDate = $strDate."-".$strMonth."-".$strYear;

									echo $strSeniorScaleDate;
								?>
							</td>
							<td align="center"><?php if($rsOfficial['SeniorScaleExempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
						</tr>
						<tr>
							<td>Selection Grade 2:</td>
							<td><?php echo $rsOfficial['SelGrade2MemoNo']; ?></td>
							<td>
								<?php
									$strSelGrade2Date = $rsOfficial['SelGrade2Date'];
		
									$strYear	= substr($strSelGrade2Date, 0,4);
									$strMonth	= substr($strSelGrade2Date, 5, 2);
									$strDate	= substr($strSelGrade2Date, 8, 2);
									$strSelGrade2Date = $strDate."-".$strMonth."-".$strYear;

									echo $strSelGrade2Date;
								?>
							</td>
							<td align="center"><?php if($rsOfficial['SelGrade2Exempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
						</tr>
						</table>
					<!-- Table 03 :: End -->
					</td>
		
				</tr>
				<tr>
					<td>Govt. Service (Adhoc):</td>
					<td>
					<?php
						$strGovtServiceAdhoc = $rsOfficial['GovtServiceAdhoc'];
		
						$strYear	= substr($strGovtServiceAdhoc, 0,4);
						$strMonth	= substr($strGovtServiceAdhoc, 5, 2);
						$strDate	= substr($strGovtServiceAdhoc, 8, 2);
						$strGovtServiceAdhoc = $strDate."-".$strMonth."-".$strYear;

						echo $strGovtServiceAdhoc;
					?>
					</td>
				</tr>
				<tr>
					<td>Govt. Service (PSC):</td>
					<td>
					<?php
						$strGovtServicePSC = $rsOfficial['GovtServicePSC'];
		
						$strYear	= substr($strGovtServicePSC, 0, 4);
						$strMonth	= substr($strGovtServicePSC, 5, 2);
						$strDate	= substr($strGovtServicePSC, 8, 2);
						$strGovtServicePSC = $strDate."-".$strMonth."-".$strYear;

						echo $strGovtServicePSC;
					?>
					</td>
				</tr>
				<tr>
					<td>Work Charge:</td>
					<td>
					<?php
						$strWorkCharge = $rsOfficial['WorkCharge'];
		
						$strYear	= substr($strWorkCharge, 0,4);
						$strMonth	= substr($strWorkCharge, 5, 2);
						$strDate	= substr($strWorkCharge, 8, 2);
						$strWorkCharge = $strDate."-".$strMonth."-".$strYear;

						echo $strWorkCharge;
					?>
					</td>
				</tr>
				<tr>
					<td>Gazetted:</td>
					<td>
						<?php
							$strGazetted = $rsOfficial['Gazetted'];
		
							$strYear	= substr($strGazetted, 0,4);
							$strMonth	= substr($strGazetted, 5, 2);
							$strDate	= substr($strGazetted, 8, 2);
							$strGazetted = $strDate."-".$strMonth."-".$strYear;

							echo $strGazetted;
						?>
					</td>
				</tr>
				<tr>
					<td>Encadrement:</td>
					<td>
						<?php
							$strEncadrement = $rsOfficial['Encadrement'];
		
							$strYear	= substr($strEncadrement, 0,4);
							$strMonth	= substr($strEncadrement, 5, 2);
							$strDate	= substr($strEncadrement, 8, 2);
							$strEncadrement = $strDate."-".$strMonth."-".$strYear;

							echo $strEncadrement;
						?>
					</td>
				</tr>
				<tr>
					<td>National Seniority:</td>
					<td>
						<?php
							$strNationalSeniority = $rsOfficial['NationalSeniority'];
		
							$strYear	= substr($strNationalSeniority, 0,4);
							$strMonth	= substr($strNationalSeniority, 5, 2);
							$strDate	= substr($strNationalSeniority, 8, 2);
							$strNationalSeniority = $strDate."-".$strMonth."-".$strYear;

							echo $strNationalSeniority;
						?>
					</td>
				</tr>
			</table>
			<!-- Table 01 :: End -->
			</td></tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="7"><b><u>Spouse Information</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td>Spouse Name</td>
			<td>District</td>
			<td>Profession</td>
			<td>Designation</td>
			<td>Organization</td>
			<td>Location</td>
			<td>Remarks</td>
		</tr>
	<?php
		$sqlSpouse = "SELECT
				hrspouse.SpouseName,
				hrtdistrict.DistrictName,
				hrspouse.Profession,
				hrspouse.Designation,
				hrspouse.Organization,
				hrspouse.Location,
				hrspouse.Remarks
		FROM
			hrspouse
			Inner Join hrtdistrict ON hrtdistrict.DistrictID = hrspouse.DistrictID
		WHERE
			hrspouse.EmpID=".$iEmpID;

		$resultSpouse	= mysqli_query($conn, $sqlSpouse);
		$rsSpouse = mysqli_fetch_array($resultSpouse);
	 ?>
	 	<tr>
			<td><?php echo $rsSpouse['SpouseName']; ?></td>
			<td><?php echo $rsSpouse['DistrictName']; ?></td>
			<td><?php echo $rsSpouse['Profession']; ?></td>
			<td><?php echo $rsSpouse['Designation']; ?></td>
			<td><?php echo $rsSpouse['Organization']; ?></td>
			<td><?php echo $rsSpouse['Location']; ?></td>
			<td><?php echo $rsSpouse['Remarks']; ?></td>
		</tr>
	</table>
	</td></tr>
	<tr><td colspan="3">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0">
		<tr bgcolor="#999999"><td colspan="3"><b><u>Children Information</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td>Child Name</td>
			<td>Date of Birth</td>
			<td>Gender</td>
		</tr>
	<?php
		$sqlChild = "SELECT
			hrchildren.ChildID,
			hrchildren.ChildName, hrchildren.DOB,
			hrchildren.SexID, hrtsex.SexName AS SexName
		FROM
			hrtsex
			Inner Join hrchildren ON hrchildren.SexID = hrtsex.SexID
		WHERE
			hrchildren.EmpID=".$iEmpID;

		$resultChild	= mysqli_query($conn, $sqlChild);

		while ($rsChild = mysqli_fetch_array($resultChild)) {
	 ?>
	 	<tr>
			<td><?php echo $rsChild['ChildName']; ?></td>
			<td><?php echo $rsChild['DOB']; ?></td>
			<td><?php echo $rsChild['SexName']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Language Information</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td>Language</td>
			<td align="center" style="width:41px">Read</td>
			<td align="center" style="width:41px">Write</td>
			<td align="center" style="width:41px">Speak</td>
		</tr>
	<?php
		$sqlLanguage = "SELECT
			hrlanguage.EmpLanguageID AS EmpLanguageID,
			hrtlanguage.LanguageName,
			hrlanguage.LRead,
			hrlanguage.LWrite,
			hrlanguage.LSpeak
		FROM
			hrtlanguage
			Inner Join hrlanguage ON hrlanguage.LanguageID = hrtlanguage.LanguageID
		WHERE
			EmpID=".$iEmpID;

		$resultLanguage	= mysqli_query($conn, $sqlLanguage);
	
		while ($rsLanguage = mysqli_fetch_array($resultLanguage)) {
	 ?>
	 	<tr>
			<td><?php echo $rsLanguage['LanguageName']; ?></td>
			<td align="center" style="width:41px"><?php if($rsLanguage['LRead'] == 1) {echo "Yes";} else {echo "No";} ?></td>
			<td align="center" style="width:41px"><?php if($rsLanguage['LWrite'] == 1) {echo "Yes";} else {echo "No";} ?></td>
			<td align="center" style="width:41px"><?php if($rsLanguage['LSpeak'] == 1) {echo "Yes";} else {echo "No";} ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Educational Information</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td>Degree</td>
			<td>Subject/ Major</td>
			<td>Name of Institute</td>
			<td>Year</td>
			<td>Div/ CGPA</td>
			<td>Country</td>
			<td>Distinction</td>
		</tr>
	<?php
		$sqlEdication = "SELECT
			EducationID,
			hrtdegree.DegreeName,
			hrtsubject.SubjectName,
			hreducation.Institution,
			hreducation.PassingYr,
			hreducation.DivCGPA,
			hrtcountry.CountryName,
			hreducation.Distinction
		FROM
			hreducation
			Inner Join hrtdegree ON hrtdegree.DegreeID = hreducation.DegreeID
			Inner Join hrtsubject ON hrtsubject.SubjectID = hreducation.MajorID
			Inner Join hrtcountry ON hrtcountry.CountryID = hreducation.CountryID
		WHERE
			EmpID=".$iEmpID;
		$resultEdication	= mysqli_query($conn, $sqlEdication);
		while ($rsEdication = mysqli_fetch_array($resultEdication)) {
	 ?>
	 	<tr>
			<td><?php echo $rsEdication['DegreeName']; ?></td>
			<td><?php echo $rsEdication['SubjectName']; ?></td>
			<td><?php echo $rsEdication['Institution']; ?></td>
			<td><?php echo $rsEdication['PassingYr']; ?></td>
			<td><?php echo $rsEdication['DivCGPA']; ?></td>
			<td><?php echo $rsEdication['CountryName']; ?></td>
			<td><?php echo $rsEdication['Distinction']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>





	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Foreign Travel: (Except for Training)</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:137px">Country</td>
			<td style="width:119px">Purpose</td>
			<td style="width:104px">From</td>
			<td style="width:104px">To</td>
			<td style="width:119px">Remark</td>
		</tr>
	<?php
		$sqlForeign = "SELECT
			ForeignTravellID,
			hrtcountry.CountryName,
			hrforeigntravell.Purpose,
			hrforeigntravell.FromDate,
			hrforeigntravell.ToDate,
			hrforeigntravell.Remarks
		FROM
			hrtcountry
			Inner Join hrforeigntravell ON hrforeigntravell.CountryID = hrtcountry.CountryID
		WHERE
			EmpID=".$iEmpID;
		$resultForeign	= mysqli_query($conn, $sqlForeign);
		while ($rsForeign = mysqli_fetch_array($resultForeign)) {
	 ?>
	 	<tr>
			<td style="width:137px"><?php echo $rsForeign['CountryName']; ?></td>
			<td style="width:119px"><?php echo $rsForeign['Purpose']; ?></td>
			<td style="width:104px"><?php echo $rsForeign['FromDate']; ?></td>
			<td style="width:104px"><?php echo $rsForeign['ToDate']; ?></td>
			<td style="width:119px"><?php echo $rsForeign['Remarks']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Training Information: (Departmental/ Local/ Foreign)</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:86px">Training Title</td>
			<td style="width:86px">Institute Name</td>
			<td style="width:102px">Country</td>
			<td style="width:86px">Topic</td>
			<td style="width:50px">Grade</td>
			<td style="width:97px">From</td>
			<td style="width:97px">To</td>
			<td style="width:80px">Sponsor</td>
		</tr>
	<?php
		$sqlTraining = "SELECT
			hrtraining.*,
			hrtcountry.CountryName
		FROM
			hrtraining
			Inner Join hrtcountry ON hrtcountry.CountryID = hrtraining.CountryID
		WHERE
			EmpID=".$iEmpID;
		$resultTraining	= mysqli_query($conn, $sqlTraining);
		while ($rsTraining = mysqli_fetch_array($resultTraining)) {
	 ?>
	 	<tr>
			<td style="width:86px"><?php echo $rsTraining['TrainingTitle']; ?></td>
			<td style="width:86px"><?php echo $rsTraining['InstitutionName']; ?></td>
			<td style="width:102px"><?php echo $rsTraining['CountryName']; ?></td>
			<td style="width:86px"><?php echo $rsTraining['TrainingTopic']; ?></td>
			<td style="width:50px"><?php echo $rsTraining['Grade']; ?></td>
			<td style="width:97px"><?php echo $rsTraining['FromDate']; ?></td>
			<td style="width:97px"><?php echo $rsTraining['ToDate']; ?></td>
			<td style="width:80px"><?php echo $rsTraining['Sponsor']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>





	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Professional Qualification/ Affiliation</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:184px">Qualification/ Affiliation</td>
			<td style="width:184px">Institution/ Organization Name</td>
			<td style="width:100px">Date</td>
			<td style="width:150px">Remarks</td>
		</tr>
	<?php
		$sqlQualification		= "SELECT * FROM hrqualification WHERE EmpID=".$iEmpID;
		$resultQualification	= mysqli_query($conn, $sqlQualification);
		while ($rsQualification = mysqli_fetch_array($resultQualification)) {
	 ?>
	 	<tr>
			<td style="width:184px"><?php echo $rsQualification['Qualification']; ?></td>
			<td style="width:184px"><?php echo $rsQualification['Institute']; ?></td>
			<td style="width:100px"><?php echo $rsQualification['QualificationDate']; ?></td>
			<td style="width:150px"><?php echo $rsQualification['Remarks']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Honour/ Awards</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:185px">Title of Honour/ Award</td>
			<td style="width:185px">Institution/ Organization Name</td>
			<td style="width:100px">Date</td>
			<td style="width:173px">Ground</td>
		</tr>
	<?php
		$sqlHonours		= "SELECT * FROM hrhonours WHERE EmpID=".$iEmpID;
		$resultHonours	= mysqli_query($conn, $sqlHonours);
		while ($rsHonours = mysqli_fetch_array($resultHonours)) {
	 ?>
	 	<tr>
			<td style="width:185px"><?php echo $rsHonours['HonoursTitle']; ?></td>
			<td style="width:185px"><?php echo $rsHonours['Institute']; ?></td>
			<td style="width:100px"><?php echo $rsHonours['HonoursDate']; ?></td>
			<td style="width:173px"><?php echo $rsHonours['Ground']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Publications</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:120px">Publication Type</td>
			<td style="width:175px">Title</td>
			<td style="width:185px">Description</td>
			<td style="width:175px">Date</td>
		</tr>
	<?php
		$sqlPublication	= "SELECT
			PublicationID,
			hrtpublicationtype.PublicationTypeName,
			hrpublication.PublicationTitle,
			hrpublication.Description,
			hrpublication.PublicationDate
		FROM
			hrtpublicationtype
			Inner Join hrpublication ON hrtpublicationtype.PublicationTypeID = hrpublication.PublicationType
		WHERE
			EmpID=".$iEmpID;
		$resultPublication	= mysqli_query($conn, $sqlPublication);
		while ($rsPublication = mysqli_fetch_array($resultPublication)) {
	 ?>
	 	<tr>
			<td style="width:120px"><?php echo $rsPublication['PublicationTypeName']; ?></td>
			<td style="width:175px"><?php echo $rsPublication['PublicationTitle']; ?></td>
			<td style="width:185px"><?php echo $rsPublication['Description']; ?></td>
			<td style="width:175px"><?php echo $rsPublication['PublicationDate']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>





	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Previous Services: (Prior to Civilian Gazetted Post/Rank)</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:113px">Name of Employee</td>
			<td style="width:108px">Employer Address</td>
			<td style="width:110px">Type of Service</td>
			<td style="width:108px">Position</td>
			<td style="width:127px">From</td>
			<td style="width:127px">To</td>
		</tr>
	<?php
		$sqlOtherServices		= "SELECT * FROM hrotherservices WHERE EmpID=".$iEmpID;
		$resultOtherServices	= mysqli_query($conn, $sqlOtherServices);
		while ($rsOtherServices = mysqli_fetch_array($resultOtherServices)) {
	 ?>
	 	<tr>
			<td style="width:113px"><?php echo $rsOtherServices['NameOfEmployee']; ?></td>
			<td style="width:108px"><?php echo $rsOtherServices['EmployerAddress']; ?></td>
			<td style="width:110px"><?php echo $rsOtherServices['TypeOfService']; ?></td>
			<td style="width:108px"><?php echo $rsOtherServices['Position']; ?></td>
			<td style="width:127px"><?php echo $rsOtherServices['FromDate']; ?></td>
			<td style="width:127px"><?php echo $rsOtherServices['ToDate']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Promotion Particulars</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:170px">Designation/ Rank</td>
			<td style="width:130px">Nature of Promotion</td>
			<td style="width:85px">Memo No.</td>
			<td style="width:105px">Memo Date</td>
			<td style="width:105px">Date of Joining</td>
			<td style="width:92px">Pay Scale</td>
		</tr>
	<?php
		$sqlPromotion	= "SELECT
			PromotionID,
			hrtdesignation.DesignationName,
			hrpromotion.NatureOfPromotionID,
			hrpromotion.MemoNo,
			hrpromotion.MemoDate,
			hrpromotion.JoinDate,
			hrtpayscale.PayScaleName
		FROM
			hrpromotion
			Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrpromotion.DesignationID
			Inner Join hrtpayscale ON hrtpayscale.PayScaleID = hrpromotion.PayScaleID
		WHERE
			EmpID=".$iEmpID;
		$resultPromotion	= mysqli_query($conn, $sqlPromotion);
		while ($rsPromotion = mysqli_fetch_array($resultPromotion)) {
	 ?>
	 	<tr>
			<td style="width:170px"><?php echo $rsPromotion['DesignationName']; ?></td>
			<td style="width:130px">
				<?php if($rsPromotion['NatureOfPromotionID'] == 1) { echo "Current Charge"; } else { echo "Regular"; } ?>
			</td>
			<td style="width:85px"><?php echo $rsPromotion['MemoNo']; ?></td>
			<td style="width:105px"><?php echo $rsPromotion['MemoDate']; ?></td>
			<td style="width:105px"><?php echo $rsPromotion['JoinDate']; ?></td>
			<td style="width:92px"><?php echo $rsPromotion['PayScaleName']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
<?php
	$sqlDisAc	= "SELECT * FROM hrdisciplinaryaction WHERE EmpID=".$iEmpID;
	$resultDisAc= mysqli_query($conn, $sqlDisAc);
	$rsDisAc	= mysqli_fetch_array($resultDisAc);
?>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Disciplinary Actions/ Criminal Prosecution</u>:</b></td></tr>
		<tr><td>
			<table align="left" cellpadding="2" cellspacing="0" border="0" style="width:300px">
				<tr>
					<td>Disciplinary case filed?</td>
					<td><?php if($rsDisAc['DisciplinaryCaseFiled'] == 1) { echo "Yes"; } else { echo "No"; } ?></td>
					<td>Proceeding Drawn?</td>
					<td><?php if($rsDisAc['ProceedingDrawn'] == 1) { echo "Yes"; } else { echo "No"; } ?></td>
				</tr>
			</table>
		</td></tr>
		<tr><td>&nbsp;</td></tr>

		<tr bgcolor="#CCCCCC">
			<td style="width:175px">Nature of Offence</td>
			<td style="width:175px">Punishment</td>
			<td style="width:164px"td>Date</td>
			<td style="width:164px">Remarks</td>
		</tr>
	<?php
		$sqlDisAcDetails	= "SELECT * FROM hrdisciplinaryactiondetails WHERE EmpID=".$iEmpID;
		$resultDisAcDetails	= mysqli_query($conn, $sqlDisAcDetails);
		while ($rsDisAcDetails = mysqli_fetch_array($resultDisAcDetails)) {
	 ?>
	 	<tr>
			<td style="width:175px"><?php echo $rsDisAcDetails['NatureOfOffence']; ?></td>
			<td style="width:175px"><?php echo $rsDisAcDetails['Punished']; ?></td>
			<td style="width:164px"><?php echo $rsDisAcDetails['PunishedDate']; ?></td>
			<td style="width:164px"><?php echo $rsDisAcDetails['Remarks']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0">
		<tr bgcolor="#999999"><td colspan="10"><b><u>ACR History</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:152px">Years ACR not submitted:</td>
		</tr>
	<?php
		$sqlACRHistory		= "SELECT * FROM hracrhistory WHERE EmpID=".$iEmpID;
		$resultACRHistory	= mysqli_query($conn, $sqlACRHistory);
		while ($rsACRHistory = mysqli_fetch_array($resultACRHistory)) {
	 ?>
	 	<tr><td style="width:75px"><?php echo $rsACRHistory['YearACRNotSubmitted']; ?></td></tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Leave Information</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:130px">Leave Type</td>
			<td style="width:100px">From</td>
			<td style="width:100px">To</td>
			<td style="width:113px">Remarks</td>
		</tr>
	<?php
		$sqlLeaveHistory = "SELECT
			LeaveHistoryID, 
			hrtleavetype.LeaveName,
			hrleavehistory.FromDate,
			hrleavehistory.ToDate,
			hrleavehistory.Remarks
		FROM
			hrtleavetype
			Inner Join hrleavehistory ON hrtleavetype.LeaveTypeID = hrleavehistory.LeaveTypeID
		WHERE
			EmpID=".$iEmpID;
		$resultLeaveHistory	= mysqli_query($conn, $sqlLeaveHistory);
		while ($rsLeaveHistory = mysqli_fetch_array($resultLeaveHistory)) {
	 ?>
	 	<tr>
			<td style="width:130px"><?php echo $rsLeaveHistory['LeaveName']; ?></td>
			<td style="width:100px"><?php echo $rsLeaveHistory['FromDate']; ?></td>
			<td style="width:100px"><?php echo $rsLeaveHistory['ToDate']; ?></td>
			<td style="width:113px"><?php echo $rsLeaveHistory['Remarks']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>Posting History of the Selected Employee</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td>Employee Name</td>
			<td>Post Name</td>
			<td>Posting</td>
			<td>From</td>
			<td>To</td>
		</tr>
	<?php
		$strPosting	= "SELECT
			hrpersonnel.FullName AS SFullName,
			hrtpost.PostName AS SPostName,
			hrtoffice.OfficeName,
			hrposting.FromDate,
			hrposting.ToDate
		FROM
			hrpersonnel
			Inner Join hrposting ON hrpersonnel.EmpID = hrposting.EmpID
			Inner Join hrtpost ON hrposting.PostID = hrtpost.postID
			Inner Join hrtoffice ON hrposting.OfficeID = hrtoffice.OfficeID
		WHERE
			hrpersonnel.EmpID=".$iEmpID;
		$resultPosting	= mysqli_query($conn, $strPosting);
		while ($rsPosting = mysqli_fetch_array($resultPosting)) {
	 ?>
	 	<tr>
			<td><?php echo $rsPosting['SFullName']; ?></td>
			<td><?php echo $rsPosting['SPostName']; ?></td>
			<td><?php echo $rsPosting['OfficeName']; ?></td>
			<td><?php echo $rsPosting['FromDate']; ?></td>
			<td><?php
				if($rsPosting['ToDate'] == "0000-00-00") {
					echo "Till Date";
				} else {
					echo $rsPosting['ToDate'];
				}
			?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="0" width="900px">
		<tr bgcolor="#999999"><td colspan="10"><b><u>On Lien</u>:</b></td></tr>
		<tr bgcolor="#CCCCCC">
			<td style="width:91px">Position</td>
			<td style="width:91px">Organization</td>
			<td style="width:112px">Address</td>
			<td style="width:107px">Country</td>
			<td style="width:98px">From Date</td>
			<td style="width:98px">To Date</td>
			<td style="width:90px">Remarks</td>
		</tr>
	<?php
		$sqlPosting	= "SELECT
			PostingID,
			hrposting.LPosition,
			hrposting.LOrganization,
			hrposting.LAddress,
			hrtcountry.CountryName,
			hrposting.FromDate,
			hrposting.ToDate,
			hrposting.LRemarks
		FROM
			hrtcountry
			Inner Join hrposting ON hrtcountry.CountryID = hrposting.LCountryID
		WHERE
			EmpID=".$iEmpID;
		$resultPosting	= mysqli_query($conn, $sqlPosting);
		while ($rsPosting = mysqli_fetch_array($resultPosting)) {
	 ?>
	 	<tr>
			<td style="width:91px"><?php echo $rsPosting['LPosition']; ?></td>
			<td style="width:91px"><?php echo $rsPosting['LOrganization']; ?></td>
			<td style="width:112px"><?php echo $rsPosting['LAddress']; ?></td>
			<td style="width:107px"><?php echo $rsPosting['CountryName']; ?></td>
			<td style="width:98px"><?php echo $rsPosting['FromDate']; ?></td>
			<td style="width:98px"><?php echo $rsPosting['ToDate']; ?></td>
			<td style="width:90px"><?php echo $rsPosting['LRemarks']; ?></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>
</table>

<?php 
	} //end of if any record found
	else
		echo "<td align='center' height='400'><font size='+2' color='#CC0000'>No PDS Data Found for Gradation No. <b>".$_SESSION['sessUserName']."</b></font><br /><br /><a href='home.php' class='MenuLink'><font size='+1'>[ Back to Home ]</font></a>";
?>
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>
