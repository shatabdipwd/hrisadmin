<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: child.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Children Information:</td></tr>
	</table>
</td></tr>

<?php include("setgradation.php");?>

<tr><td>
	<?php
		$iUpdateID				= $_REQUEST['updateid'];
		$_SESSION['UpdateID']	= $iUpdateID;

		$sqlChildUpd	= "SELECT * FROM hrchildren WHERE ChildID=".$_SESSION['UpdateID'];
		$resultChildUpd	= mysqli_query($conn, $sqlChildUpd);
		$rsChildUpd 	= mysqli_fetch_array($resultChildUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmChildren" action="childBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmChildren" action="childUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:650px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:170px">Child Name</td>
			<td style="width:180px">Date of Birth</td>
			<td style="width:163px">Gender</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><input type="text" name="txtChildName" maxlength="250" border="1" style="width:150px" value="<?php echo $rsChildUpd['ChildName']; ?>" />
			</td>
			<td>
				<?php
					if($rsChildUpd['DOB'] != "" ) {
						$strDateOfBirth = $rsChildUpd['DOB'];

						$strYear	= substr($strDateOfBirth, 0,4);
						$strMonth	= substr($strDateOfBirth, 5, 2);
						$strDate	= substr($strDateOfBirth, 8, 2);
						$strDateOfBirth = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strDateOfBirth = "";
					}
				?>
				<input type="text" name="txtDateOfBirth" id="txtDateOfBirth" border="1" value="<?php echo $strDateOfBirth; ?>" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfBirth'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<select name="cboGender" style="width:145px">
				<?php
					$sqlSex		= "SELECT * FROM hrtsex";
					$resultSex	= mysqli_query($conn, $sqlSex);

					while ($rsSex = mysqli_fetch_array($resultSex)) { ?>
					<option value="<?php echo $rsSex['SexID']; ?>" <?php if($rsChildUpd['SexID'] == $rsSex['SexID']) echo "selected" ?> ><?php echo $rsSex['SexName']; ?></option>
				<?php }; ?>
				</select>
			</td>
			<td align="center">
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:100px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:100px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</td></tr>

	<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:650px; border-collapse:collapse">
	<?php
		$sqlChild = "SELECT
			hrchildren.ChildID,
			hrchildren.ChildName, hrchildren.DOB,
			hrchildren.SexID, hrtsex.SexName AS SexName
		FROM
			hrtsex
			Inner Join hrchildren ON hrchildren.SexID = hrtsex.SexID
		WHERE
			hrchildren.EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			hrchildren.ChildID DESC";

		$resultChild	= mysqli_query($conn, $sqlChild);

		while ($rsChild = mysqli_fetch_array($resultChild)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:170px"><?php echo $rsChild['ChildName']; ?></td>
			<td style="width:180px"><?php echo date('d-m-Y',strtotime($rsChild['DOB'])); ?></td>
			<td style="width:163px"><?php echo $rsChild['SexName']; ?></td>
			<td align="center"><a href="childUpdate.php?updateid=<?php echo $rsChild['ChildID']; ?>" title="Edit this Record">Edit</a></td>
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
