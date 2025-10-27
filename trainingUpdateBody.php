<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: training.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Training: Departmental/Local/Foreign</td></tr>
	</table>
</td></tr>

<?php include("setgradation.php");?>

<tr><td>
	<?php
		$iUpdateID				= $_REQUEST['updateid'];
		$_SESSION['UpdateID']	= $iUpdateID;

		$sqlTrainingUpd		= "SELECT * FROM hrtraining WHERE TrainingID=".$_SESSION['UpdateID'];
		$resultTrainingUpd	= mysqli_query($conn, $sqlTrainingUpd);
		$rsTrainingUpd 		= mysqli_fetch_array($resultTrainingUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmTraining" action="trainingBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmTraining" action="trainingUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>

	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:92px">Training Title</td>
			<td style="width:86px">Institute</td>
			<td style="width:102px">Country</td>
			<td style="width:80px">Topic</td>
			<td style="width:50px">Grade</td>
			<td style="width:97px">From</td>
			<td style="width:97px">To</td>
			<td style="width:80px">Sponsor</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td><input type="text" name="txtTrainingTitle" maxlength="250" border="1" style="width:80px" value="<?php echo $rsTrainingUpd['TrainingTitle']; ?>" /></td>
			<td><input type="text" name="txtInstituteName" maxlength="250" border="1" style="width:80px" value="<?php echo $rsTrainingUpd['InstitutionName']; ?>" /></td>
			<td>
				<select name="cboCountry" style="width:100px">
				<?php
					$sqlCountry		= "SELECT * FROM hrtcountry";
					$resultCountry	= mysqli_query($conn, $sqlCountry);

					while ($rsCountry = mysqli_fetch_array($resultCountry)) { ?>
					<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsTrainingUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?> ><?php echo $rsCountry['CountryName']; ?></option>
				<?php } ?>
				</select>
			</td>
            
            <!-- <td><input type="text" name="cboTrainingTopic" maxlength="250" border="1" style="width:80px" value="<?php echo $rsTrainingTopic['TrainingTopicName']; ?>" /></td> -->
            
			<td>
				<select name="cboTrainingTopic" style="width:80px">
				<?php
					$sqlTrainingTopic	= "SELECT * FROM hrttrainingtopic";
					$resultTrainingTopic	= mysqli_query($conn, $sqlTrainingTopic);

					while ($rsTrainingTopic = mysqli_fetch_array($resultTrainingTopic)) { ?>
					<option value="<?php echo $rsTrainingTopic['TrainingTopicID']; ?>" <?php if($rsTrainingTopic['TrainingTopicID'] == $rsTrainingUpd['TopicID']) echo "selected" ?> ><?php echo $rsTrainingTopic['TrainingTopicName']; ?></option>
				<?php }; ?>
				</select>
			</td>
            
            
			<td><input type="text" name="txtGrade" maxlength="250" border="1" style="width:45px" value="<?php echo $rsTrainingUpd['Grade']; ?>" /></td>
			<td>
				<?php
					if($rsTrainingUpd['FromDate'] != "" ) {
						$strFromDate = $rsTrainingUpd['FromDate'];

						$strYear	= substr($strFromDate, 0,4);
						$strMonth	= substr($strFromDate, 5, 2);
						$strDate	= substr($strFromDate, 8, 2);
						$strFromDate = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strFromDate = "";
					}
				?>
				<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:70px" value="<?php echo $strFromDate; ?>" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<?php
					if($rsTrainingUpd['ToDate'] != "" ) {
						$strToDate = $rsTrainingUpd['ToDate'];

						$strYear	= substr($strToDate, 0,4);
						$strMonth	= substr($strToDate, 5, 2);
						$strDate	= substr($strToDate, 8, 2);
						$strToDate = $strDate."-".$strMonth."-".$strYear;
					} else {
						$strToDate = "";
					}
				?>
				<input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:70px" value="<?php echo $strToDate; ?>" />
				<a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a>
			</td>
			<td>
				<select name="cboSponsor" style="width:80px">
				<?php
					$sqlTrainingSponsor	= "SELECT * FROM hrttrainingsponsor";
					$resultTrainingSponsor	= mysqli_query($conn, $sqlTrainingSponsor);

					while ($rsTrainingSponsor = mysqli_fetch_array($resultTrainingSponsor)) { ?>
					<option value="<?php echo $rsTrainingSponsor['SponsorID']; ?>" <?php if($rsTrainingSponsor['SponsorID'] == $rsTrainingUpd['SponsorID']) echo "selected" ?> ><?php echo $rsTrainingSponsor['SponsorName']; ?></option>
				<?php }; ?>
				</select>
			</td>
			<td>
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
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$sqlForeign	= "SELECT
				hrtraining.TrainingID,
				hrtraining.TrainingTitle,
				hrtraining.InstitutionName,
				hrtcountry.CountryName,
				hrttrainingtopic.TrainingTopicName,
				hrtraining.Grade,
				hrtraining.FromDate,
				hrtraining.ToDate,
				hrttrainingsponsor.SponsorName
			FROM
				hrtraining
				Inner Join hrttrainingsponsor ON hrtraining.SponsorID = hrttrainingsponsor.SponsorID
				Inner Join hrttrainingtopic ON hrttrainingtopic.TrainingTopicID = hrtraining.TopicID
				Inner Join hrtcountry ON hrtcountry.CountryID = hrtraining.CountryID
			WHERE
				EmpID=".$_SESSION['sessEmpID']."
			ORDER BY
				hrtraining.FromDate DESC";


		
		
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
			<td style="width:92px"><?php echo $rsForeign['TrainingTitle']; ?></td>
			<td style="width:86px"><?php echo $rsForeign['InstitutionName']; ?></td>
			<td style="width:102px"><?php echo $rsForeign['CountryName']; ?></td>
			<td style="width:80px"><?php echo $rsForeign['TrainingTopicName']; ?></td>
			<td style="width:53px"><?php echo $rsForeign['Grade']; ?></td>
			<td style="width:97px"><?php echo date("d-m-Y",strtotime($rsForeign['FromDate'])); ?></td>
			<td style="width:97px"><?php echo date("d-m-Y",strtotime($rsForeign['ToDate'])); ?></td>
			<td style="width:84px"><?php echo $rsForeign['SponsorName']; ?></td>
			<td align="center"><a href="trainingUpdate.php?updateid=<?php echo $rsForeign['TrainingID']; ?>" title="Edit this Record">Edit</a></td>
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
