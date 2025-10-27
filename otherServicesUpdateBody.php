<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: otherServices.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Previous Services: (Before Gazetted Post)</td></tr>
	</table>
</td></tr>


<?php include("setgradation.php");?>
<tr><td>&nbsp;</td></tr>


<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlOtherServicesUpd	= "SELECT * FROM hrotherservices WHERE OtherServicesID=".$_SESSION['UpdateID'];
	$resultOtherServicesUpd	= mysqli_query($conn, $sqlOtherServicesUpd);
	$rsOtherServicesUpd = mysqli_fetch_array($resultOtherServicesUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmOtherServices" action="otherServicesBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmOtherServices" action="otherServicesUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:150px">Employer</td>
			<td style="width:150px">Employer Address</td>
			<td style="width:120px">Type of Service</td>
			<td style="width:120px">Position</td>
			<td style="width:100px">From</td>
			<td style="width:100px">To</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><input type="text" name="txtNameOfEmployee" maxlength="250" border="1" style="width:140px" value="<?php echo $rsOtherServicesUpd['NameOfEmployee']; ?>" /></td>
			<td><input type="text" name="txtEmployerAddress" maxlength="1000" border="1" style="width:140px" value="<?php echo $rsOtherServicesUpd['EmployerAddress']; ?>" /></td>
			<td><input type="text" name="txtTypeOfService" maxlength="1000" border="1" style="width:110px" value="<?php echo $rsOtherServicesUpd['TypeOfService']; ?>" /></td>
			<td><input type="text" name="txtPosition" maxlength="250" border="1" style="width:110px" value="<?php echo $rsOtherServicesUpd['Position']; ?>" /></td>
			<td>
				<?php
					$strFromDate = $rsOtherServicesUpd['FromDate'];

					$strYear	= substr($strFromDate, 0,4);
					$strMonth	= substr($strFromDate, 5, 2);
					$strDate	= substr($strFromDate, 8, 2);
					if($strFromDate == ""){
						$strFromDate = "";
					} else {
						$strFromDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:70px" value="<?php echo $strFromDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<?php
					$strToDate = $rsOtherServicesUpd['ToDate'];

					$strYear	= substr($strToDate, 0,4);
					$strMonth	= substr($strToDate, 5, 2);
					$strDate	= substr($strToDate, 8, 2);
					if($strToDate == ""){
						$strToDate = "";
					} else {
						$strToDate	= $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:70px" value="<?php echo $strToDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:60px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:60px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</form>
</td></tr>

<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$iCounter = 0;
		$sqlOtherServices		= "SELECT * FROM hrotherservices WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY OtherServicesID ASC";
		$resultOtherServices	= mysqli_query($conn, $sqlOtherServices);

		while ($rsOtherServices = mysqli_fetch_array($resultOtherServices)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:146px"><?php echo $rsOtherServices['NameOfEmployee']; ?></td>
			<td style="width:146px"><?php echo $rsOtherServices['EmployerAddress']; ?></td>
			<td style="width:117px"><?php echo $rsOtherServices['TypeOfService']; ?></td>
			<td style="width:118px"><?php echo $rsOtherServices['Position']; ?></td>
			<td style="width:93px"><?php echo date('d-m-Y',strtotime($rsOtherServices['FromDate'])); ?></td>
			<td style="width:94px"><?php echo date('d-m-Y',strtotime($rsOtherServices['ToDate'])); ?></td>
			<td align="center"><a href="otherServicesUpdate.php?updateid=<?php echo $rsOtherServices['OtherServicesID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
	</table>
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
