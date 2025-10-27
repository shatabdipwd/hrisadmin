<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: currentStatus.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Current Job Status:</td></tr>
	</table>
</td></tr>


<?php include("setgradation.php"); ?>

<tr><td>
<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlCurrStatusUpd		= "SELECT JobStatusID, JobStatusDate, JobStatusRemarks FROM hrofficial WHERE OfficialID=".$_SESSION['UpdateID'];
	$resultCurrStatusUpd	= mysqli_query($conn, $sqlCurrStatusUpd);
	$rsCurrStatusUpd		= mysqli_fetch_array($resultCurrStatusUpd);
?>
	<form name="frmCurrentStatus" action="currentStatusUpdateBodyAction.php" method="post" onSubmit="return checkEmpty();">
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
	<tr class="MenuCap"><td align="left">Current Job Status of <?php echo $_SESSION['sessFullName']; ?></td></tr>
	<tr><td>
	<!-- structure of main table -->
	<table align="center" cellpadding="2" cellspacing="0" border="0" width="100%">
		<tr class="HiRow">
			<td style="width:100px; font-weight:bold">Status:</td>
			<td>
				<select name="cboJobStatusID" style="width:250px">
                <?php
				if($_SESSION['sessUserType'] == 5) {
					$status_query="select * from hrjobstatus where ID in(1,2) order by OrderID";
				}
				else {
				 $status_query="select * from hrjobstatus order by OrderID";
				}
				
					  $result_status=mysqli_query($conn, $status_query) or die(mysqli_error($conn));
					  while($row_status=mysqli_fetch_array($result_status)) { ?>
					<option value="<?php echo $row_status['ID'];?>" <?php if($rsCurrStatusUpd['JobStatusID'] == $row_status['ID']) echo "selected"; ?> ><?php echo $row_status['JobStatus'];?></option>
					<?php } ?>
				</select>
			</td>
		</tr>
		<tr>
			<td>Status Date:</td>
			<td>
			<?php
				$strJobStatusDate = $rsCurrStatusUpd['JobStatusDate'];

				$strYear	= substr($strJobStatusDate, 0,4);
				$strMonth	= substr($strJobStatusDate, 5, 2);
				$strDate	= substr($strJobStatusDate, 8, 2);
				$strJobStatusDate = $strDate."-".$strMonth."-".$strYear;
			?>

			<input type="text" name="txtStatusDate" id="txtStatusDate" border="1" readonly="true" style="width:230px" value="<?php echo $strJobStatusDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtStatusDate'); return false;"><img src="images/calendar.png" border="0"></a></td>
		</tr>
		<tr>
			<td valign="top">Remarks:</td>
			<td colspan="3"><textarea name="txtRemarks" rows="3" style="width:245px"><?php echo $rsCurrStatusUpd['JobStatusRemarks']; ?></textarea></td>
		</tr>
		<tr>
		<td>&nbsp;</td>
		<td align="center">
			<input type="submit" name="btnInsert" value="Update" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
	</table>	
	<!-- structure of main table -->
	</td></td>
	</table>
	</form>
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>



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