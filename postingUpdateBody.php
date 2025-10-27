<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: posting.php');
	}
?>
<?php
	$iFlag = 0;
	if($_POST['btnSearch'] != "") {
		$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo=".fFormatString($_POST['txtSearchGradation']);
		$strSearch = mysqli_query($conn, $sqlSearch);
		$rsSearch = mysqli_fetch_array($strSearch);
		$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
		$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
		$_SESSION['sessFullName'] = $rsSearch['FullName'];
		$iFlag = 1;
	}
?>

<table align="center" style="width:800px;">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:805px;">
		<tr class="pageHeading"><td>Posting Record Editing</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->


<!-- Search by emp id -->
<tr><td>
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if($_SESSION['sessEmpID'] == "") { ?>
		<tr  bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>
		<?php } ?>
	</table>
</td></tr>


<tr height="20"><td valign="bottom"><b>Edit Posting Info.</b></td></tr>
<!-- Data Editing Form               -->
<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlPostingUpd		= "SELECT * FROM hrposting WHERE PostingID=".$_SESSION['UpdateID'];
	$resultPostingUpd	= mysqli_query($conn, $sqlPostingUpd);
	$rsPostingUpd		= mysqli_fetch_array($resultPostingUpd);
	$iPostID			= $rsPostingUpd['PostID'];
?>

	<tr><td>
	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmPosting" action="postingBodyInsertAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmPosting" action="postingBodyUpdateAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>

	<table align="left" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#999999">
		<tr bgcolor="#999999">
			<td style="width:400px"><b>Select Posted Office:</b></td>
			<td><b>Other Posting Info.:</b></td>
		</tr>



		<!-- Select Offices START -->
		<tr>
			<td valign="top" align="center">
				<select name="cboZone" onfocus="listPosts(this.value, <?php echo $iPostID; ?>)" onchange="listPosts(this.value, <?php echo $iPostID; ?>)" style="width:390px" size="15">
				
				<?php 
				if($_SESSION['sessUserType']==5)  { 
				$sqlZone	= "SELECT * FROM hrtoffice WHERE OfficeID=".$rsPostingUpd['OfficeID'];
				$resultZone	= mysqli_query($conn, $sqlZone);
				$rsZone = mysqli_fetch_array($resultZone); 
				?>
				<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($rsPostingUpd['OfficeID'] == $rsZone['OfficeID']) echo "selected" ?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php
				} else {
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($rsPostingUpd['OfficeID'] == $rsZone['OfficeID']) echo "selected" ?>><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($rsPostingUpd['OfficeID'] == $rsZone['OfficeID']) echo "selected" ?>><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName	";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($rsPostingUpd['OfficeID'] == $rsZone['OfficeID']) echo "selected" ?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php } 
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID<>0 ORDER BY OfficeName	";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($rsPostingUpd['OfficeID'] == $rsZone['OfficeID']) echo "selected" ?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php }	}
				
				?>
				</select>
			</td>
			<!-- Other Posting Information START -->
			<td>
				<table border="0" cellpadding="2" cellspacing="0" width="100%">
				<tr>
					<td><b>Post:</b></td>
					<td>						
					<!-- place holder for post combo -->
					<div id="holderPosts"><font color="#FF0000">Select an office from left side</font></div>
					</td>
				</tr>
				<tr>
					<td width="35%"><b>From Date:</b></td>
					<td width="65%">
					<?php
						if($rsPostingUpd['FromDate'] != "") {
							$strPostingFromDate = $rsPostingUpd['FromDate'];
	
							$strYear	= substr($strPostingFromDate, 0,4);
							$strMonth	= substr($strPostingFromDate, 5, 2);
							$strDate	= substr($strPostingFromDate, 8, 2);
							$strPostingFromDate = $strDate."-".$strMonth."-".$strYear;
						} else {
							$strPostingFromDate = "";
						}
					?>
					<input type="text" name="txtDateFrom" id="txtDateFrom" border="1" value="<?php echo $strPostingFromDate; ?>" style="width:100px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a> (dd-mm-yyyy)</td>
				</tr>
				<tr>
					<td><b>To Date:</b></td>
					<td>
					<?php
						if($rsPostingUpd['ToDate'] != "") {
							if($rsPostingUpd['ToDate'] == "0000-00-00") {
								$strPostingToDate = "";
							} else {
								$strPostingToDate = $rsPostingUpd['ToDate'];
	
								$strYear	= substr($strPostingToDate, 0,4);
								$strMonth	= substr($strPostingToDate, 5, 2);
								$strDate	= substr($strPostingToDate, 8, 2);
								$strPostingToDate = $strDate."-".$strMonth."-".$strYear;
							}
						} else {
							$strPostingToDate = "";
						}
					?>
					<input type="text" name="txtDateTo" id="txtDateTo" border="1" value="<?php echo $strPostingToDate; ?>" style="width:100px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a> (dd-mm-yyyy)</td>
				</tr>
                
                <?php if($_SESSION['sessUserType']!=5) { ?>
				<tr>
					<td><b>Pay Scale:</b></td>
					<td>
					<select name="cboPayScale" style="width:110px">
					<?php
						$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
						$resultPayScale		= mysqli_query($conn, $sqlPayScale);
					
						while ($rsPayScale = mysqli_fetch_array($resultPayScale)) { ?>
						<option value="<?php echo $rsPayScale['PayScaleID']; ?>" <?php if($rsPostingUpd['PayScaleID'] == $rsPayScale['PayScaleID']) echo "selected" ?>><?php echo $rsPayScale['PayScaleName']; ?></option>
					<?php } ?>
					</select>
					</td>
				</tr>
                
				<tr>
					<td><b>Charge Type:</b></td>
					<td>
                    <select name="txtLastPay" style="width:150px">
                    <option value="1" <?php if($rsPostingUpd['LastPay']==1) echo "Selected";?>>Regular Charge</option>
                    <option value="2" <?php if($rsPostingUpd['LastPay']==2) echo "Selected";?>>Current Charge</option>
                    <option value="3" <?php if($rsPostingUpd['LastPay']==3) echo "Selected";?>>Additional Charge</option>
                    </select>
                    
                    
                   </td>
				</tr>
                
				<tr>
					<td><b>Reserve Info.:</b></td>
					<td><input type="text" name="txtDeputation" maxlength="250" value="<?php echo $rsPostingUpd['Deputation']; ?>" border="1" style="width:215px" /></td>
				</tr>
                
				<tr>
					<td><b>Country:</b></td>
					<td>
					<select name="cboCountry" style="width:220px">
					<?php
						$sqlCountry		= "SELECT * FROM hrtcountry";
						$resultCountry	= mysqli_query($conn, $sqlCountry);
					
						while ($rsCountry = mysqli_fetch_array($resultCountry)) { ?>
						<option value="<?php echo $rsCountry['CountryID']; ?>" <?php if($rsPostingUpd['CountryID'] == $rsCountry['CountryID']) echo "selected" ?>><?php echo $rsCountry['CountryName']; ?></option>
					<?php } ?>
					</select>
					</td>
				</tr>
                
                <?php } else { ?>
                
                <input type="hidden" name="cboPayScale" value="<?php echo $rsPostingUpd['PayScaleID']; ?>" />
                <input type="hidden" name="txtLastPay" value="<?php echo $rsPostingUpd['LastPay']; ?>" />
                <input type="hidden" name="txtDeputation" value="<?php echo $rsPostingUpd['Deputation']; ?>" />
                <input type="hidden" name="cboCountry" value="<?php echo $rsPostingUpd['CountryID']; ?>" />
                
                <?php } ?>
                
				<tr>
					<td>&nbsp;</td>
					<td>
						<input type="submit" name="btnInsert" value="Save" style="width:80px" />
						<input type="button" name="btnBack" value="Cancel" style="width:80px" onclick="Javascript: history.back();" />
					</td>
				</tr>					
			  </table>
			</td>
			<!-- Other Posting Information END -->
		</tr>
		<!-- Select Offices END -->
	</table>
	</form>
</td></tr>		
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
