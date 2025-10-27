<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: leave.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Leave Information:</td></tr>
	</table>
</td></tr>
	
<?php include("setgradation.php");?>
<tr><td>&nbsp;</td></tr>


<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlLeaveHistoryUpd	= "SELECT * FROM hrleavehistory WHERE LeaveHistoryID=".$_SESSION['UpdateID'];
	$resultLeaveHistoryUpd	= mysqli_query($conn, $sqlLeaveHistoryUpd);
	$rsLeaveHistoryUpd = mysqli_fetch_array($resultLeaveHistoryUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmLeave" action="leaveBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmLeave" action="leaveUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:600px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:150px">Leave Type</td>
			<td style="width:100px">From</td>
			<td style="width:100px">To</td>
			<td style="width:150px">Remarks</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
				<select name="cboLeaveType" style="width:140px">
				<?php
					$sqlLeave		= "SELECT * FROM hrtleavetype";
					$resultLeave	= mysqli_query($conn, $sqlLeave);

					while ($rsLeave = mysqli_fetch_array($resultLeave)) { ?>
					<option value="<?php echo $rsLeave['LeaveTypeID']; ?>" <?php if($rsLeaveHistoryUpd['LeaveTypeID'] == $rsLeave['LeaveTypeID']) echo "selected" ?> ><?php echo $rsLeave['LeaveName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td>
				<?php
					$strFromDate = $rsLeaveHistoryUpd['FromDate'];

					$strYear	= substr($strFromDate, 0,4);
					$strMonth	= substr($strFromDate, 5, 2);
					$strDate	= substr($strFromDate, 8, 2);
					if($strFromDate == "") {
						$strFromDate = "";
					} else {
						$strFromDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:70px" value="<?php echo $strFromDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<?php
					$strToDate = $rsLeaveHistoryUpd['ToDate'];

					$strYear	= substr($strToDate, 0,4);
					$strMonth	= substr($strToDate, 5, 2);
					$strDate	= substr($strToDate, 8, 2);
					if($strToDate == "") {
						$strToDate = "";
					} else {
						$strToDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:70px" value="<?php echo $strToDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td><input type="text" name="txtRemarks" maxlength="250" border="1" style="width:140px" value="<?php echo $rsLeaveHistoryUpd['Remarks']; ?>" /></td>
			<td align="center">
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:70px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:70px" />
			<?php } ?>
			</td>
		</tr>
	</table>	
</td></tr>

<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:600px; border-collapse:collapse">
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
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			LeaveHistoryID ASC";

		$resultLeaveHistory	= mysqli_query($conn, $sqlLeaveHistory);
		$iCounter = 0;
		while ($rsLeaveHistory = mysqli_fetch_array($resultLeaveHistory)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:150px"><?php echo $rsLeaveHistory['LeaveName']; ?></td>
			<td style="width:100px"><?php echo date("d-m-Y",strtotime($rsLeaveHistory['FromDate'])); ?></td>
			<td style="width:100px"><?php echo date("d-m-Y",strtotime($rsLeaveHistory['ToDate'])); ?></td>
			<td style="width:150px"><?php echo $rsLeaveHistory['Remarks']; ?></td>
			<td align="center"><a href="leaveUpdate.php?updateid=<?php echo $rsLeaveHistory['LeaveHistoryID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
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
