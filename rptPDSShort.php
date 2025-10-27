<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>PDS</title>
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
</head>

<body leftmargin="1" rightmargin="1" topmargin="1" bottommargin="1">
<?php
	include_once("common/connection.php");
	if(isset($_REQUEST['rptid'])) {
		$iEmpID	= $_REQUEST['rptid'];
	} else {
		$iEmpID	= 1;
	}
?>

<?php
	$rowsPerPage = 1;	// how many rows to show per page
	$pageNum = 1;		// by default we show first page
	if(isset($_GET['rptid'])) {	// if $_GET['page'] defined, use it as page number
		$pageNum = $_GET['rptid'];
	}

	$offset = ($pageNum - 1) * $rowsPerPage;	// counting the offset



	// how many rows we have in database
	$query   = "SELECT COUNT(EmpID) AS numrows FROM hrpersonnel";
	$result  = mysqli_query($conn, $query) or die('Error, query failed');
	$row     = mysqli_fetch_array($result, mysqli_ASSOC);
	$numrows = $row['numrows'];

	// how many pages we have when using paging?
	$maxPage = ceil($numrows/$rowsPerPage);

	// print the link to access each page
	$self = $_SERVER['PHP_SELF'];
	$nav  = '';

	for($page = 1; $page <= $maxPage; $page++) {
	   if ($page == $pageNum) {
		  $nav .= " $page "; // no need to create a link to current page
	   }
	   else {
		  $nav .= " <a href=\"$self?rptid=$page\">$page</a> ";
	   }
	}


	// creating previous and next link plus the link to go straight to the first and last page
	if ($pageNum > 1) {
	   $page  = $pageNum - 1;
	   $prev  = " <a href=\"$self?rptid=$page\">[Prev]</a> ";
	}
	else {
	   $prev  = '&nbsp;'; // we're on page one, don't print previous link
	}

	if ($pageNum < $maxPage) {
	   $page = $pageNum + 1;
	   $next = " <a href=\"$self?rptid=$page\">[Next]</a> ";
	}
	else {
	   $next = '&nbsp;'; // we're on the last page, don't print next link
	}
	?>
<table align="left" cellpadding="0" cellspacing="0" border="0">
	<!--<tr><td>
	<table cellpadding="2" cellspacing="2" border="0" width="100%">
		<td align="center" width="50px"><?php echo $prev; ?></td>
		<td>&nbsp;</td>
		<td align="center" width="50px"><?php echo $next; ?></td>
	</table>
	</td></tr>-->

	<tr><td colspan="2">&nbsp;</td></tr>

	<tr><td align="center" colspan="2"><h3>Personnel Data Sheet</h3></td></tr>


	<tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
		<tr><td colspan="10" class="ReportPDSHeadingMain">General Information:</td></tr>
		<?php

			$sqlPersonnel = "SELECT
					SUBSTRING(hrpersonnel.GradationNo, LOCATE('-', hrpersonnel.GradationNo) + 1) AS GradationNo,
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
					hrpersonnel.TaxID,
					hrpersonnel.FreedomFighter,
					hrpersonnel.GovtAccomodation
				FROM
					hrpersonnel
					Left Join hrtdistrict ON hrtdistrict.DistrictID = hrpersonnel.DistrictID
					Left Join hrtsex ON hrtsex.SexID = hrpersonnel.SexID
					Left Join hrtreligion ON hrtreligion.ReligionID = hrpersonnel.ReligionID
					Left Join hrtmaritalstatus ON hrtmaritalstatus.MaritalStatusID = hrpersonnel.MaritalStatusID
					Left Join hrtbloodgroup ON hrtbloodgroup.BloodGroupID = hrpersonnel.BloodGroupID
				WHERE
					hrpersonnel.EmpID=".$iEmpID;

			$resultPersonnel	= mysqli_query($conn, $sqlPersonnel);
			$rsPersonnel		= mysqli_fetch_array($resultPersonnel);

			//For Showing Designation, Posting & current posting date
			$strPosting1	= "SELECT
								hrposting.EmpID,
								hrtpost.PostName,
								hrtoffice.OfficeName,
								hrposting.FromDate
							FROM
								hrposting
								Inner Join hrtpost ON hrtpost.PostID = hrposting.PostID
								Inner Join hrtoffice ON hrtoffice.OfficeID = hrposting.OfficeID
							WHERE
								hrposting.EmpID=".$iEmpID."
							ORDER BY
								hrposting.FromDate DESC
							LIMIT 1";

			$resultPosting1	= mysqli_query($conn, $strPosting1);
			$rsPosting1 = mysqli_fetch_array($resultPosting1);

		?>
		
			<tr><td>
			<!-- Table 02 :: START -->
			<table align="left" cellpadding="0" cellspacing="0" border="0" width="650px">
			<tr><td valign="top" style="width:600px">
			<!-- Table 03 :: START -->
				<table cellpadding="2" cellspacing="0" border="0" style="width:500px">
				<tr>
					<td style="width:115px" class="ReportPDSBold">Gradation No.:</td>
					<td style="width:485px"><?php 
					echo $rsPersonnel['GradationNo'];
					 ?></td>
				</tr>
				<tr>
					<td class="ReportPDSBold">Full Name:</td>
					<td><?php echo $rsPersonnel['FullName']; ?></td>
				</tr>
				<tr>
					<td class="ReportPDSBold">Father's Name:</td>
					<td><?php echo $rsPersonnel['FatherName']; ?></td>
				</tr>
				<tr>
					<td class="ReportPDSBold">Mother's Name:</td>
					<td><?php echo $rsPersonnel['MotherName']; ?></td>
				</tr>
		
				<tr><td colspan="2">
					<!-- Innser Table :: START -->
					<table cellpadding="2" cellspacing="0" border="0" style="width:500px">
					<tr>
						<td style="width:110px" class="ReportPDSBold">National ID No.:</td>
						<td style="width:180px"><?php echo $rsPersonnel['NationalID']; ?></td>
						<td style="width:110px" class="ReportPDSBold">Date of Birth:</td>
						<td style="width:180px">
						<?php
							$strDateOfBirth = $rsPersonnel['DOB'];
		
							if(($strDateOfBirth != "") or ($strDateOfBirth == "--")) {
								$strYear	= substr($strDateOfBirth, 0,4);
								$strMonth	= substr($strDateOfBirth, 5, 2);
								$strDate	= substr($strDateOfBirth, 8, 2);
								$strDateOfBirth = $strDate."-".$strMonth."-".$strYear;
							} else {
								$strDateOfBirth = "";
							}

							echo $strDateOfBirth;
						?>						</td>
					</tr>
					<tr>
						<td style="width:110px" class="ReportPDSBold">Home District:</td>
						<td style="width:180px"><?php echo $rsPersonnel['DistrictName']; ?></td>
						<td class="ReportPDSBold">Gender:</td>
						<td><?php echo $rsPersonnel['SexName']; ?></td>
					</tr>
					<tr>
						<td class="ReportPDSBold">Religion:</td>
						<td><?php echo $rsPersonnel['ReligionName']; ?></td>
						<td class="ReportPDSBold">Marital Status:</td>
						<td><?php echo $rsPersonnel['MaritalStatusName']; ?></td>
					</tr>

					<tr>
						<td class="ReportPDSBold">Blood Group:</td>
						<td><?php echo $rsPersonnel['BloodGroupName']; ?></td>
						<td class="ReportPDSBold">Designation:</td>
						<td><?php echo $rsPosting1['PostName']; ?></td>
					</tr>
					<tr>
						<td class="ReportPDSBold">Posting:</td>
						<td colspan="3" valign="top"><?php echo $rsPosting1['OfficeName']; ?></td>
						</tr>
					<tr>
					  <td class="ReportPDSBold">&nbsp;</td>
					  <td valign="top">&nbsp;</td>
					  <td class="ReportPDSBold">Posting Date:</td>
					  <td><?php echo date('d-m-Y',strtotime($rsPosting1['FromDate'])); ?></td>
					  </tr>
					</table>
					<!-- Innser Table :: END -->
				</td></tr>
				</table>
				<!-- Table 03 :: END -->
				</td>
				<td align="right" valign="top">
				<?php
					if($rsPersonnel['ImagePath'] == "" ) {
						echo '<img src="images/PP/PP.gif" width="120px" height="150px" brder="1px" title="No photograph" />';
					}else {
						$iFile = file_exists("images/PP/".$rsPersonnel['ImagePath']);
						if($iFile == 1) {
							echo '<img src="images/PP/'.$rsPersonnel['ImagePath'].'" border="1px" width="120px" height="150px" />';
						} else {
							echo '<img src="images/PP/PP.gif" width="120px" height="150px" brder="1px" title="No photograph" />';
						}
					}
				?>
				</td>
				</tr>
			</table>
			<!-- Table 02 :: END -->
			</td></tr>
		
			<tr><td align="left">
			<!-- Table 04 :: START -->
			<table align="left" cellpadding="2" cellspacing="0" border="0" style="width:650px">
					<tr>
						<td class="ReportPDSBold">Phone (Residence):</td>
						<td><?php echo $rsPersonnel['PhoneRes']; ?></td>
						<td class="ReportPDSBold">Phone (Mobile):</td>
						<td><?php echo $rsPersonnel['PhoneMobile']; ?></td>
					</tr>
				<tr>
					<td valign="top" style="width:115px" class="ReportPDSBold">Present Address:</td>
					<td style="width:290px"><?php echo $rsPersonnel['AddressPresent']; ?></td>
					<td valign="top" style="width:115px" class="ReportPDSBold">Permanent Address:</td>
					<td style="width:290px"><?php echo $rsPersonnel['AddressPermanent']; ?></td>
				</tr>
				<tr>
					<td class="ReportPDSBold">Email (personal):</td>
					<td><?php echo $rsPersonnel['Email']; ?></td>
					<td class="ReportPDSBold">Tax ID No.:</td>
					<td><?php echo $rsPersonnel['TaxID']; ?></td>
				</tr>
				<tr>
					<td class="ReportPDSBold">Govt. Accomodation:</td>
					<td><?php if ($rsPersonnel['GovtAccomodation'] == 1) { echo "Yes";} else {echo "No";} ?></td>
					<td colspan="2">
                    <table> <tr><td>
                    <b>Freedom Fighter:</b> <?php if ($rsPersonnel['FreedomFighter'] == 1) { echo "Yes";} else { echo "No";} ?></td></tr>
                   <tr><td><b>Child of Freedom Fighter:</b> <?php if ($rsPersonnel['ChildFreedomFighter'] == 1) { echo "Yes";} else { echo "No";} ?></td></tr>
                   <tr><td><b>Grandchild of Freedom Fighter:</b> <?php if ($rsPersonnel['GrandchildFreedomFighter'] == 1) { echo "Yes";} else { echo "No";} ?></td></tr></table>
                    </td>
				</tr>
			</table>
			<!-- Table 04 :: END -->
			</td></tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>



	



	<tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr><td colspan="10" class="ReportPDSHeadingMain">Educational Information:</td></tr>
			</table>
		</td></tr>

		<tr><td colspan="10">
			<table align="left" cellpadding="2" cellspacing="1" border="0" width="650px" class="ReportPDSBorderSubTable">
				<tr class="ReportPDSSubHeading">
					<td>Degree:</td>
					<td>Major Subject:</td>			
					<td>Year:</td>
					<td>Result:</td>
					<td>Institute:</td>
					<td>Country:</td>
					<td>Distinction:</td>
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
					<td><?php echo $rsEdication['PassingYr']; ?></td>
					<td><?php echo $rsEdication['DivCGPA']; ?></td>
					<td><?php echo $rsEdication['Institution']; ?></td>		
					<td><?php echo $rsEdication['CountryName']; ?></td>
					<td><?php echo $rsEdication['Distinction']; ?></td>
				</tr>
			<?php } ?>
			</table>
		</td></tr>
		</table>

	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	



 

	<?php
		$sqlOfficial	= "SELECT
				hrofficial.CadreName,
				hrtempclass.EmpClassName,
				hrtbcsbatch.BatchName,
				hrtdesignation.DesignationName AS EntryDesignation,
				hrtpayscale.PayScaleName,
				hrtempgrade.EmpGradeName,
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
				Inner Join hrtempgrade ON hrtempgrade.EmpGradeName = hrofficial.GradeID
				Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrofficial.EntryDesignationID
				Inner Join hrtpayscale ON hrtpayscale.PayScaleID = hrofficial.EntryPayScaleID
				Inner Join hrtbcsbatch ON hrofficial.BCSBatch=hrtbcsbatch.BatchID

			WHERE hrofficial.EmpID=".$iEmpID;
		$resultOfficial	= mysqli_query($conn, $sqlOfficial);
		$rsOfficial		= mysqli_fetch_array($resultOfficial);
	?>

	<tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr><td colspan="10" class="ReportPDSHeadingMain">Service Information</td></tr>
			</table>
		</td></tr>

		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr>
					<td class="ReportPDSBold">Cadre:</td>
					<td><?php echo $rsOfficial['CadreName']; ?></td>
					<td class="ReportPDSBold">Class:</td>
					<td><?php echo $rsOfficial['EmpClassName']; ?></td>
					<td class="ReportPDSBold">Grade::</td>
					<td><?php echo $rsOfficial['EmpGradeName']; ?></td>
				</tr>
				<tr>
					<td class="ReportPDSBold">BSC Batch:</td>
					<td><?php echo $rsOfficial['BatchName']; ?></td>
					<td class="ReportPDSBold">Entry Pay Scale:</td>
					<td><?php echo $rsOfficial['PayScaleName']; ?></td>
					<td class="ReportPDSBold">Entry Designation:</td>
					<td colspan="3"><?php echo $rsOfficial['EntryDesignation']; ?></td>
				</tr>
			</table>
		</td></tr>
		</table>
	</td></tr>
	<tr><td>



	<tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
			<tr>
			<td style="width:300px" align="left" valign="top">
				<!-- Table: Recruitment History -->
				<table align="left" cellpadding="3" cellspacing="0" border="0" width="250px" class="ReportPDSBorderSubTable">
				<tr>
					<td class="ReportPDSBold" width="150px">Recruitment History</td>
					<td class="ReportPDSBold" width="100px">Date</td>
				</tr>
				<tr>
					<td>Govt. Service (Adhoc):</td>
					<td>
					<?php echo $rsOfficial['GovtServiceAdhoc']; ?>
					</td>
				</tr>
				<tr>
					<td>Govt. Service (PSC):</td>
					<td>
					<?php echo $rsOfficial['GovtServicePSC']; ?>
					</td>
				</tr>
				<tr>
					<td>Working Charge:</td>
					<td>
					<?php echo $rsOfficial['WorkCharge']; ?>
					</td>
				</tr>
				<tr>
					<td>Gazetted:</td>
					<td>
					<?php echo $rsOfficial['Gazetted']; ?>
					</td>
				</tr>
				<tr>
					<td>Encadrement:</td>
					<td>
					<?php echo $rsOfficial['Encadrement']; ?>
					</td>
				</tr>
				<tr>
					<td>Seniority:</td>
					<td>
					<?php echo $rsOfficial['NationalSeniority']; ?>
					</td>
				</tr>
				</table>
				<!-- Table: Recruitment History ENDS -->
			</td>
			<td align="left" valign="top">
				<!---  Table: Service History ----------->
				<table align="left" cellpadding="3" cellspacing="0" border="0" style="width:400px" class="ReportPDSBorderSubTable">
				<tr>
					<td class="ReportPDSBold" width="120px">Service History</td>
					<td class="ReportPDSBold" width="130px">Memo No.</td>
					<td class="ReportPDSBold" width="100px">Date</td>
					<td class="ReportPDSBold" width="50px">Exempted</td>
				</tr>
				<tr>
					<td>Confirmation:</td>
					<td><?php echo $rsOfficial['ConfMemoNo']; ?></td>
					<td><?php /*echo date('d-m-Y',strtotime($rsOfficial['ConfDate']));*/ echo $rsOfficial['ConfDate'];?></td>
					<td align="center"><?php if($rsOfficial['ConfExempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
				</tr>
				<tr>
					<td>Selection Grade 1:</td>
					<td><?php echo $rsOfficial['SelGrade1MemoNo']; ?></td>
					<td><?php echo $rsOfficial['SelGrade1Date']; ?></td>
					<td align="center"><?php if($rsOfficial['SelGrade1Exempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
				</tr>
				<tr>
					<td>Selection Grade 2:</td>
					<td><?php echo $rsOfficial['SelGrade2MemoNo']; ?></td>
					<td><?php echo $rsOfficial['SelGrade2Date']; ?></td>
					<td align="center"><?php if($rsOfficial['SelGrade2Exempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
				</tr>
				<tr>
					<td>Senior Scale:</td>
					<td><?php echo $rsOfficial['SeniorScaleMemoNo']; ?></td>
					<td><?php echo $rsOfficial['SeniorScaleDate']; ?></td>
					<td align="center"><?php if($rsOfficial['SeniorScaleExempted'] == 1) {echo "Yes"; } else {echo "No"; } ?></td>
				</tr>
				</table>
				<!---  Table: Service History ENDS ------->
			</td>
			</tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>



	<tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr><td colspan="10" class="ReportPDSHeadingMain">Promotion Particulars:</td></tr>
			</table>
		</td></tr>

		<tr><td colspan="10">
			<table align="left" cellpadding="2" cellspacing="1" border="0" width="650px" class="ReportPDSBorderSubTable">
				<tr class="ReportPDSSubHeading">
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
					EmpID=".$iEmpID."
		ORDER BY
			hrpromotion.JoinDate ASC";
				$resultPromotion	= mysqli_query($conn, $sqlPromotion);
				while ($rsPromotion = mysqli_fetch_array($resultPromotion)) {
			 ?>
				<tr>
					<td style="width:170px" valign="top"><?php echo $rsPromotion['DesignationName']; ?></td>
					<td style="width:130px" valign="top">
						<?php if($rsPromotion['NatureOfPromotionID'] == 1) { echo "Current Charge"; } else { echo "Regular"; } ?>
					</td>
					<td style="width:85px" valign="top"><?php echo $rsPromotion['MemoNo']; ?></td>
					<td style="width:105px" valign="top"><?php echo date('d-m-Y',strtotime($rsPromotion['MemoDate'])); ?></td>
					<td style="width:105px" valign="top"><?php echo date('d-m-Y',strtotime($rsPromotion['JoinDate'])); ?></td>
					<td style="width:92px" valign="top"><?php echo $rsPromotion['PayScaleName']; ?></td>
				</tr>
			<?php } ?>
			</table>
		</td></tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr><td colspan="10" class="ReportPDSHeadingMain">Posting History of the Selected Employee:</td></tr>
			</table>
		</td></tr>

		<tr><td colspan="10">
			<table align="left" cellpadding="5" cellspacing="0" width="650px"
				style="
					border-right:1px solid #000000;
					border-left:1px solid #000000;
					border-top:1px solid #000000;
			">
				<tr class="ReportPDSSubHeading">
					<td style="border-bottom:1px solid #000000;">Post Name</td>
					<td style="border-bottom:1px solid #000000;">Posting</td>
					<td style="border-bottom:1px solid #000000;">From</td>
					<td style="border-bottom:1px solid #000000;">To</td>
				</tr>
			<?php
				$strPosting	= "SELECT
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
					hrpersonnel.EmpID=".$iEmpID."
				ORDER BY
					FromDate ASC";
				$resultPosting	= mysqli_query($conn, $strPosting);
				while ($rsPosting = mysqli_fetch_array($resultPosting)) {
			 ?>
				<tr>
					<td style="border-bottom:1px solid #000000;"><?php echo $rsPosting['SPostName']; ?>&nbsp;</td>
					<td style="border-bottom:1px solid #000000;"><?php echo $rsPosting['OfficeName']; ?>&nbsp;</td>
					<td style="border-bottom:1px solid #000000;"><?php echo date('d-m-Y',strtotime($rsPosting['FromDate'])); ?>&nbsp;</td>
					<td style="border-bottom:1px solid #000000;"><?php
						if($rsPosting['ToDate'] == "0000-00-00") {
							echo "Till Date";
						} else {
							echo date('d-m-Y',strtotime($rsPosting['ToDate']));
						}
					?></td>
				</tr>
			<?php } ?>
			</table>
		</td></tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>
    
    
    	<tr><td class="ReportPDSBorderTD" cellpadding="3">
		<table align="left" cellpadding="3" cellspacing="0" border="0" style="width:650px">
		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr><td colspan="10" class="ReportPDSHeadingMain">Training Information:</td></tr>
			</table>
		</td></tr>

		<tr><td colspan="10">
		<table align="left" cellpadding="3" cellspacing="0" border="0" width="650px" class="ReportPDSBorderSubTable">
			<tr class="ReportPDSSubHeading">
				<td width="150px">Training Title:</td>
				<td width="50px">Topic:</td>
				<td width="50px">Grade:</td>
				<td width="100px">Institute:</td>
				<td width="50px">Country:</td>			
				<td width="100px">From:</td>
				<td width="100px">To:</td>
				<td width="50px">Sponsor:</td>
			</tr>
		<?php
			$sqlTraining = "SELECT
				hrtraining.*,
				hrtcountry.CountryName,
				hrttrainingsponsor.SponsorName,
				hrttrainingtopic.TrainingTopicName
			FROM
				hrtraining
				Inner Join hrtcountry ON hrtcountry.CountryID = hrtraining.CountryID
				Inner Join hrttrainingsponsor ON hrttrainingsponsor.SponsorID=hrtraining.SponsorID
				Inner Join hrttrainingtopic ON hrttrainingtopic.TrainingTopicID = hrtraining.TopicID
			WHERE
				EmpID=".$iEmpID."
				ORDER By hrtraining.FromDate ASC";
			$resultTraining	= mysqli_query($conn, $sqlTraining);
			while ($rsTraining = mysqli_fetch_array($resultTraining)) {
		 ?>
			<tr>
				<td valign="top"><?php echo $rsTraining['TrainingTitle']; ?>&nbsp;</td>
				<td valign="top"><?php echo $rsTraining['TrainingTopicName']; ?>&nbsp;</td>
				<td valign="top"><?php echo $rsTraining['Grade']; ?>&nbsp;</td>
				<td valign="top"><?php echo $rsTraining['InstitutionName']; ?>&nbsp;</td>
				<td valign="top"><?php echo $rsTraining['CountryName']; ?>&nbsp;</td>			
				<td valign="top"><?php echo date('d-m-Y',strtotime($rsTraining['FromDate'])); ?>&nbsp;</td>
				<td valign="top"><?php echo date('d-m-Y',strtotime($rsTraining['ToDate'])); ?>&nbsp;</td>
				<td valign="top"><?php echo $rsTraining['SponsorName']; ?>&nbsp;</td>
			</tr>
		<?php } ?>
		</table>
	</td></tr>
	</table>

	</td></tr>
	<tr><td colspan="8">&nbsp;</td></tr>
    
    
    <tr><td class="ReportPDSBorderTD">
		<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
		<tr><td colspan="10">
			<table align="left" cellpadding="3" cellspacing="1" border="0" style="width:650px">
				<tr><td colspan="10" class="ReportPDSHeadingMain">Foreign Travel: (Except for Training):</td></tr>
			</table>
		</td></tr>

		<tr><td colspan="10">
			<table align="left" cellpadding="2" cellspacing="1" border="0" width="650px" class="ReportPDSBorderSubTable">
				<tr class="ReportPDSSubHeading">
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
					EmpID=".$iEmpID."
					Order By FromDate ASC";
				$resultForeign	= mysqli_query($conn, $sqlForeign);
				while ($rsForeign = mysqli_fetch_array($resultForeign)) {
			 ?>
				<tr>
					<td style="width:137px"><?php echo $rsForeign['CountryName']; ?></td>
					<td style="width:119px"><?php echo $rsForeign['Purpose']; ?></td>
					<td style="width:104px"><?php echo date('d-m-Y',strtotime($rsForeign['FromDate'])); ?></td>
					<td style="width:104px"><?php echo date('d-m-Y',strtotime($rsForeign['ToDate'])); ?></td>
					<td style="width:119px"><?php echo $rsForeign['Remarks']; ?></td>
				</tr>
			<?php } ?>
			</table>
		</td></tr>
		</table>
	</td></tr>
	<tr><td colspan="10">&nbsp;</td></tr>




	<tr><td colspan="10">&nbsp;</td></tr>
</table>
</body>
</html>
