<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: foreignTravel.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Foreign Travel: (Except Training)</td></tr>
	</table>
</td></tr>

<?php include("setgradation.php");?>

<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlForeignUpd	= "SELECT * FROM hrforeigntravell WHERE ForeignTravellID=".$_SESSION['UpdateID'];
	$resultForeignUpd	= mysqli_query($conn, $sqlForeignUpd);
	$rsForeignUpd = mysqli_fetch_array($resultForeignUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmForeignTravel" action="foreignTravelBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmForeignTravel" action="foreignTravelUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:800px;border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:110px">Country</td>
			<td style="width:190px">Purpose</td>
			<td style="width:100px">From</td>
			<td style="width:100px">To</td>
			<td style="width:190px">Remark</td>
			<td style="width:80px">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top">
				<select name="cboCountry" style="width:100px">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysqli_query($conn, $sqlCountry);
	
					while ($rsCountry = mysqli_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsForeignUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td valign="top"><input type="text" name="txtPurpose" maxlength="250" border="1" style="width:180px" value="<?php echo $rsForeignUpd['Purpose']; ?>" /></td>
			<td valign="top">
				<?php
					if($rsForeignUpd['FromDate'] != "" ) {
						$strDateFrom = $rsForeignUpd['FromDate'];

						$strYear	= substr($strDateFrom, 0,4);
						$strMonth	= substr($strDateFrom, 5, 2);
						$strDate	= substr($strDateFrom, 8, 2);
						$strDateFrom = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strDateFrom = "";
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" value="<?php echo $strDateFrom; ?>" style="width:70px" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td valign="top">
				<?php
					if($rsForeignUpd['ToDate'] != "" ) {
						$strDateTo = $rsForeignUpd['ToDate'];

						$strYear	= substr($strDateTo, 0,4);
						$strMonth	= substr($strDateTo, 5, 2);
						$strDate	= substr($strDateTo, 8, 2);
						$strDateTo = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strDateTo = "";
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" value="<?php echo $strDateTo; ?>" style="width:70px" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td valign="top"><input type="text" name="txtRemarks" maxlength="1000" border="1" style="width:180px" value="<?php echo $rsForeignUpd['Remarks']; ?>" /></td>
			<td valign="top">
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:70px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:70px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</form>
</td></tr>

<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:800px;border-collapse:collapse">
	<?php
		$sqlForeign	= "SELECT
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
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			ForeignTravellID ASC";

		$resultForeign	= mysqli_query($conn, $sqlForeign);

		while ($rsForeign = mysqli_fetch_array($resultForeign)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:110px"><?php echo $rsForeign['CountryName']; ?></td>
			<td style="width:200px"><?php echo $rsForeign['Purpose']; ?></td>
			<td style="width:100px"><?php echo date("d-m-Y",strtotime($rsForeign['FromDate'])); ?></td>
			<td style="width:100px"><?php echo date("d-m-Y",strtotime($rsForeign['ToDate'])); ?></td>
			<td style="width:200px"><?php echo $rsForeign['Remarks']; ?></td>
			<td align="center" style="width:80px"><a href="foreignTravelUpdate.php?updateid=<?php echo $rsForeign['ForeignTravellID']; ?>" title="Edit this Record">Edit</a></td>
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