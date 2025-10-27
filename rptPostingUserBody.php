<?php
	// Formatting date
	if(($_POST["txtFromDate"] <> "" ) || ($_POST['txtFromDate'] <> "--")) {
		$strFromDate	= $_POST['txtFromDate'];

		$strDate	= substr($strFromDate, 0, 2);
		$strMonth	= substr($strFromDate, 3, 2);
		$strYear	= substr($strFromDate, 6,4);
		$strQryFromDate = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST["txtToDate"] <> "" ) || ($_POST['txtToDate'] <> "--")) {
		$strToDate	= $_POST['txtToDate'];

		$strDate	= substr($strToDate, 0, 2);
		$strMonth	= substr($strToDate, 3, 2);
		$strYear	= substr($strToDate, 6,4);
		$strQryToDate	= $strYear."-".$strMonth."-".$strDate;
	}
?>

<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Posting Dates of Officers</td></tr>
</table>

<form name="frmLPRDate" action="rptPostingsUser.php" method="post">
	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Search for PRL Dates:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">
		<!--<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1 || $_POST['rdoChoice']=='') echo "checked='checked'";?>  /></td>
			<td colspan="2"><span onclick="selRadio(0);" style="cursor:pointer">PRL date of all officers</span></td>
		</tr> -->

		<tr class="HiRow">
			<!--<td style="width:20px"><input type="radio" name="rdoChoice" value="2" <?php if($_POST['rdoChoice']==2) echo "checked='checked'";?> /></td>-->
			<td>&nbsp;&nbsp;Posting Before: <input type="text" name="txtFromDate" id="txtFromDate" readonly="true" border="1" value="<?php echo $strFromDate; ?>" style="width:100px" onfocus="selRadio(1);" /><a href="#" onClick="cdp1.showCalendar(this, 'txtFromDate'); selRadio(1);"><img src="images/calendar.png" border="0"></a></td>
			<!--<td>To: <input type="text" name="txtToDate" id="txtToDate" readonly="true" border="1" value="<?php echo $strToDate; ?>" style="width:100px" onfocus="selRadio(1);" /><a href="#" onClick="cdp1.showCalendar(this, 'txtToDate'); selRadio(1);"><img src="images/calendar.png" border="0"></a></td>-->
		</tr>
        
        <!--<tr class="HiRow">
			<td colspan="4"><input type="radio" name="class" value="hrofficial.ClassID=2 OR hrofficial.ClassID=6" <?php if($_POST['class']=='hrofficial.ClassID=2 OR hrofficial.ClassID=6' || $_POST['class']=='') echo "checked='checked'";?>/>Class1 Officers<input type="radio" name="class" value="hrofficial.ClassID=3" /> Sub-Assistant Engineer</td>
		</tr>-->
        
         <tr class="HiRow">
			<td colspan="4">&nbsp;&nbsp;Select Designation &nbsp;&nbsp;<select name="cboEntryDesignation" style="width:150px;">
            <option value="0">Select Designation</option>
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation order by OrderID ASC";
					$resultDesignation	= mysqli_query($conn,$sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($rsOfficialUpd['EntryDesignationID'] == $rsDesignation['DesignationID']) echo "selected" ?> ><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php }; ?>
			</select></td>
		</tr>
        
        
        
        <tr class="HiRow">
			<td colspan="4"><input type="radio" name="ce" value="1" <?php if($_POST['ce']==1 || $_POST['ce']=='') echo "checked='checked'";?>/>Civil Engineer <input type="radio" name="ce" value="2" /> E/M Engineer</td>
		</tr>
        

		<!--<tr class="HiRow">
			<td colspan="4"><strong>Sort By:</strong>
				<!--<input type="checkbox" name="chkSortGradationNo" value="GradationNo" <?php if(isset($_POST["chkSortGradationNo"])) echo " checked='checked'" ?> />Gradation
				<input type="checkbox" name="chkSortDesignationName" value="DesignationName" <?php if(isset($_POST["chkSortDesignationName"])) echo " checked='checked'" ?> />Designation
				<input type="checkbox" name="chkSortOfficeName" value="OfficeName" <?php if(isset($_POST["chkSortOfficeName"])) echo " checked='checked'" ?> />Office Name
				<input type="checkbox" name="chkSortLPRDate" value="LPRDate" <?php if(isset($_POST["chkSortLPRDate"])) echo " checked='checked'" ?> />PRL Date
			</td>
		</tr>-->

		<tr><td align="center" colspan="4"><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td></tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>


<?php
	//if search button is clicked only then the resuly will be displayed
	
		if($_POST["cboEntryDesignation"]!=0) {
			$where='AND hrtdesignation.DesignationID='.$_POST['cboEntryDesignation'];
	} 
?>
<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:80px">Gradation</td>
		<td style="width:220px">Full Name</td>
		<td style="width:200px">Designation</td>
		<td style="width:200px">Current Office</td>
		<td style="width:100px" align="right">Posting Date</td>
	</tr>
<?php
			$sqlVacantSince = "SELECT
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							posting.FromDate,
							hrtdesignation.DesignationName,
							hrofficial.CurrentDesignationID,
							hrofficial.JobStatusID,
							hrjobstatus.JobStatus
						FROM
							hrtpost
							Inner Join hrpersonnel ON hrpersonnel.EmpID=hrtpost.EmpID
							Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
							Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID  
							LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
							LEFT JOIN
							(
							SELECT 
								hrposting.EmpID,
								MAX(hrposting.FromDate) AS FromDate
							FROM hrposting
							GROUP BY hrposting.EmpID
							) AS posting ON posting.EmpID=hrtpost.EmpID
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=11 AND hrofficial.JobStatusID!=15 
							AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6 OR hrofficial.ClassID=3)
							AND hrtpost.EmpID!=0
							AND hrpersonnel.OrderID!=0
							AND ce=".$_POST["ce"]."
							AND posting.FromDate < '".$strQryFromDate."'
							$where
							ORDER BY hrtdesignation.OrderID ASC, hrpersonnel.OrderID ASC";
							
							
	/*AND posting.FromDate BETWEEN '".$strQryFromDate."' AND '".$strQryToDate."'*/
	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
		$i++;
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<td align="right"><?php echo date('d-m-Y',strtotime($rsVacantSince['FromDate'])); ?></td>
	</tr>
<?php } ?>
	<tr>
		<td colspan="5" align="center"><b>Total <?php echo $i;?> officer(s) listed</b></td>
	</tr>
</table>
</div>


<table id="calendarTable">
	<tbody id="calendarTableHead">
		<tr>
			<td colspan="4" align="left">
				<select id="selectMonth">
					<option value="0">January</option>
					<option value="1">February</option>
					<option value="2">March</option>
					<option value="3">April</option>
					<option value="4">May</option>
					<option value="5">June</option>
					<option value="6">July</option>
					<option value="7">August</option>
					<option value="8">September</option>
					<option value="9">October</option>
					<option value="10">November</option>
					<option value="11">December</option>
				</select>
			</td>
			<td colspan="2" align="center"><select id="selectYear"></select></td>
			<td align="right"><a href="#" id="closeCalendarLink">X</a></td>
		</tr>
	</tbody>
	<tbody id="calendarTableDays">
		<tr id="calenderDaysIndex">
			<td>Mo</td><td>Tu</td><td>We</td><td>Thu</td><td>Fr</td><td>Sa</td><td>Su</td>
		</tr>
	</tbody>
	<tbody id="calendar"></tbody>
</table>