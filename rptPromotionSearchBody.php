<form name="frmPromotion" action="rptPromotionSearch.php" method="post">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Report: Eligibility for Promotion/Selection Grade/Senior Scale</td></tr>
	</table>

	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Select Criteria for Promotion:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="2" border="0">
		<tr class="HiRow">
			<td colspan="2" align="right"><b>Select Current Designation:</b></td>
			<td colspan="2" align="right">
				<select name="cboDesignation" style="width:200px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation ORDER BY DesignationName";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['cboDesignation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>
		<tr class="HiRow">
			<td align="center" style="width:30px"><input type="checkbox" name="chkFoundation" value="1" <?php if($_POST['chkFoundation']==1) echo 'checked'; ?> /></td>
			<td style="width:175px">Foundation Training</td>
			<td align="center" style="width:30px"><input type="checkbox" name="chkDeptExam" value="4" <?php if($_POST['chkDeptExam']==4) echo 'checked'; ?> /></td>
			<td style="width:175px">All Dept. Exams Passed</td>
		</tr>		
		<tr class="HiRow">			
			<td align="center"><input type="text" name="txtNumYr" style="width:15px; background:#FFFF99; text-align:right" value="<?php if($_POST['txtNumYr']=="") echo '0'; else echo $_POST['txtNumYr']; ?>" maxlength="2" /></td>
			<td align="left">Years of Regular Service</td>
			<td align="center"><input type="checkbox" name="chkSrScale" value="5" <?php if($_POST['chkSrScale']==5) echo 'checked'; ?> /></td>
			<td>Senior Scale Passed</td>
		</tr>		
		<tr class="HiRow">
			<td align="center"><input type="text" name="txtYrInPosition" style="width:15px; background:#FFFF99; text-align:right" value="<?php if($_POST['txtYrInPosition']=="") echo '0'; else echo $_POST['txtYrInPosition']; ?>" maxlength="2" /></td>
			<td align="left">Years in Current Position</td>
			<td colspan="2" align="right"><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td>
		</tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>

<?php 
	//if search button is clicked only then the resuly will be displayed
	if($_POST['btnSearch'] != "") {	
	
	//storing post data in variables
	$sDesig			=	$_POST['cboDesignation'];
	$iYrService		=	$_POST['txtNumYr'];
	$iYrCurPos		=	$_POST['txtYrInPosition'];
	$sFoundation	=	$_POST['chkFoundation'];
	$sDeptExam		=	$_POST['chkDeptExam'];
	$sSrScale		=	$_POST['chkSrScale'];
	$sFilter		=	"";
?>
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:80px">Gradation#</td>
		<td style="width:160px">Full Name</td>
		<td style="width:150px">Designation</td>
		<td style="width:200px">Post</td>
		<td style="width:200px">Office</td>
	</tr>
	<?php
		//making search clause
		$sFilter	= " AND hrofficial.CurrentDesignationID = ".$sDesig;
		if($iYrService != 0) $sFilter	=	$sFilter." AND DATE_ADD(hrofficial.ConfDate, INTERVAL + ".$iYrService." YEAR) < CURDATE()";
		if($iYrCurPos != 0) $sFilter	=	$sFilter." AND DATE_ADD(d.PromoDate, INTERVAL + ".$iYrCurPos." YEAR) < CURDATE()";
		
		//applying filter based on the checkbox selection
		if($sFoundation != "") $sFilter = $sFilter." AND a.ExamID = ".$sFoundation;
		if($sDeptExam != "") $sFilter = $sFilter." AND b.ExamID = ".$sDeptExam;
		if($sSrScale != "") $sFilter = $sFilter." AND c.ExamID = ".$sSrScale;
				
		//preparing the final query
		$sqlRptQuery = 	"SELECT 
							hrpersonnel.EmpID, 
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtpost.PostName,
							hrtoffice.OfficeName
						FROM hrpersonnel
						INNER JOIN hrofficial 
							ON hrofficial.EmpID = hrpersonnel.EmpID
						LEFT JOIN hrtdesignation 
							ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
						LEFT JOIN hrtpost 
							ON hrtpost.EmpID=hrpersonnel.EmpID
						LEFT JOIN hrtoffice 
							ON hrtoffice.OfficeID=hrtpost.OfficeID
						LEFT JOIN 
							(SELECT EmpID, ExamID FROM hrserviceexam WHERE ExamID = 1)  a
							ON a.EmpID=hrpersonnel.EmpID
						LEFT JOIN 
							(SELECT EmpID, ExamID FROM hrserviceexam WHERE ExamID = 4)  b
							ON b.EmpID=hrpersonnel.EmpID
						LEFT JOIN 
							(SELECT EmpID, ExamID FROM hrserviceexam WHERE ExamID = 5)  c
							ON c.EmpID=hrpersonnel.EmpID
						LEFT JOIN
							(SELECT EmpID, MAX(JoinDate) AS PromoDate  FROM hrpromotion WHERE NatureOfPromotionID=2 GROUP BY EmpID) d
							ON d.EmpID=hrpersonnel.EmpID
						WHERE hrofficial.JobStatusID=1".$sFilter;
							
		//echo $sqlRptQuery;
		
		$resultVacantSince	= mysqli_query($conn, $sqlRptQuery);
		
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
	?>
	 	<tr>
			<td><?php echo $rsVacantSince['GradationNo']; ?></td>
			<td><a href="rptOfficersProfile.php?i=<?php echo $rsVacantSince['EmpID']; ?>"><?php echo $rsVacantSince['FullName']; ?></a></td>
			<td><?php echo $rsVacantSince['DesignationName']; ?></td>
			<td><?php echo $rsVacantSince['PostName']; ?></td>			
			<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		</tr>
	<?php 
	} //while
	?>
</table>
<?php 
} // end of btnSearch
?>
