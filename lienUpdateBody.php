<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: lien.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Lien Information:</td></tr>
	</table>
</td></tr>


<?php include("setgradation.php");?>
<tr><td>&nbsp;</td></tr>


<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlPostingUpd	= "SELECT * FROM hrposting WHERE PostingID=".$_SESSION['UpdateID'];
	$resultPostingUpd	= mysqli_query($conn, $sqlPostingUpd);
	$rsPostingUpd = mysqli_fetch_array($resultPostingUpd);
	?>
	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmLien" action="lienBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmLien" action="lienUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:100px">Position</td>
			<td style="width:100px">Employer</td>
			<td style="width:100px">Organization</td>
			<td style="width:100px">Country</td>
			<td style="width:100px">From Date</td>
			<td style="width:100px">To Date</td>
			<td style="width:100px">Remarks</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><input type="text" name="txtPosition" maxlength="250" border="1" style="width:95px" value="<?php echo $rsPostingUpd['LPosition']; ?>" /></td>
			<td><input type="text" name="txtOrganization" maxlength="250" border="1" style="width:95px" value="<?php echo $rsPostingUpd['LOrganization']; ?>" /></td>
			<td><input type="text" name="txtAddress" maxlength="1000" border="1" style="width:95px" value="<?php echo $rsPostingUpd['LAddress']; ?>" /></td>
			<td>
				<select name="cboCountry" style="width:95px">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysqli_query($conn, $sqlCountry);
	
					while ($rsCountry = mysqli_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsCountry['CountryID'] == $rsPostingUpd['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td>
				<?php
					if($rsPostingUpd['FromDate'] <> "") {
						$strFromDate = $rsPostingUpd['FromDate'];
						$strYear	= substr($strFromDate, 0,4);
						$strMonth	= substr($strFromDate, 5, 2);
						$strDate	= substr($strFromDate, 8, 2);
						$strFromDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:70px" value="<?php echo $strFromDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a>
				</td>
			<td>
				<?php
					if($rsPostingUpd['ToDate'] <> "") {
						$strToDate = $rsPostingUpd['ToDate'];
						$strYear	= substr($strToDate, 0,4);
						$strMonth	= substr($strToDate, 5, 2);
						$strDate	= substr($strToDate, 8, 2);
						$strToDate = $strDate."-".$strMonth."-".$strYear;
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:70px" value="<?php echo $strToDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td><input type="text" name="txtRemarks" maxlength="250" border="1" style="width:95px" value="<?php echo $rsPostingUpd['LRemarks']; ?>" /></td>
			<td align="center">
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
			Inner Join hrposting ON hrtcountry.CountryID = hrposting.CountryID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
			AND InLien=1
		ORDER BY
			hrposting.FromDate ASC";
		$resultPosting	= mysqli_query($conn, $sqlPosting);

		$iCounter = 0;
		while ($rsPosting = mysqli_fetch_array($resultPosting)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:102px"><?php echo $rsPosting['LPosition']; ?></td>
			<td style="width:102px"><?php echo $rsPosting['LOrganization']; ?></td>
			<td style="width:102px"><?php echo $rsPosting['LAddress']; ?></td>
			<td style="width:100px"><?php echo $rsPosting['CountryName']; ?></td>
			<td style="width:100px"><?php echo date("d-m-Y",strtotime($rsPosting['FromDate'])); ?></td>
			<td style="width:100px"><?php echo date("d-m-Y",strtotime($rsPosting['ToDate'])); ?></td>
			<td style="width:102px"><?php echo $rsPosting['LRemarks']; ?></td>
			<td align="center"><a href="lienUpdate.php?updateid=<?php echo $rsPosting['PostingID']; ?>" title="Edit this Record">Edit</a></td>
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
