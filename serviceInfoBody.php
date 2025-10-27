<?php
	if($_POST['btnSearch'] != "") {
		if($_SESSION['sessUserType'] == 1) {
			$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo='".fFormatString($_POST['txtSearchGradation'])."'";
		} else {
			$sqlSearch = "SELECT
					hrpersonnel.EmpID,
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrofficial.ClassID
				FROM
					hrpersonnel
				Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
				WHERE
					hrpersonnel.GradationNo = '".fFormatString($_POST['txtSearchGradation']) ."' AND hrofficial.ClassID = " . $_SESSION['sessUserType'];
					
		}
		$resultSearch = mysqli_query($conn, $sqlSearch);

		if(mysqli_num_rows($resultSearch) > 0) {
			$rsSearch = mysqli_fetch_array($resultSearch);
			$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
			$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
			$_SESSION['sessFullName'] = $rsSearch['FullName'];
			check_editing_access($rsSearch['ClassID']);
		} else {
			$_SESSION['sessEmpID'] = NULL;
			$_SESSION['sessGradationNo'] = NULL;
			$_SESSION['sessFullName'] = NULL;
		}
	}

	if($_SESSION['sessEmpID'] != NULL) {
		$sql	= "SELECT * FROM hrofficial WHERE EmpID=".$_SESSION['sessEmpID'];
		$result	= mysqli_query($conn, $sql);
		$num_rows = mysqli_num_rows($result);

		if($num_rows > 0){
			$rsOfficialUpd		= mysqli_fetch_array($result);
			$strUpdateAddress	= "serviceInfoUpdate.php?updateid=".$rsOfficialUpd['OfficialID'];
			header('Location: '.$strUpdateAddress);
		}
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Official Information:</td></tr>
	</table>
</td></tr>

<?php include("setgradationempty.php"); ?>

<tr><td>&nbsp;</td></tr>


<tr><td>
	<!-- Table 01 :: Start -->
	<form name="frmServiceInfo" action="serviceInfoBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr>
			<td style="width:115px">Cadre Name:</td>
			<td style="width:290px"><input type="text" name="txtCadreName" maxlength="32" border="1" style="width:245px" value="BCS (PWD)" /></td>
			<td style="width:115px">Class:</td>
			<td style="width:290px">
				<select name="cboEmpClass" style="width:250px">
				<!-- Restricting unauthorized editing of Emp Class -->
					<?php
						if($_SESSION['sessUserType'] == 1) {
							$sqlEmpClass = "SELECT * FROM hrtempclass";
						}elseif($_SESSION['sessUserType'] == 2) {
							$sqlEmpClass = "SELECT * FROM hrtempclass WHERE EmpClassID = 2";
						}elseif($_SESSION['sessUserType'] == 3) {
							$sqlEmpClass = "SELECT * FROM hrtempclass WHERE EmpClassID = 3";
						}
						$resultEmpClass		= mysqli_query($conn, $sqlEmpClass);
		
						while ($rsEmpClass	= mysqli_fetch_array($resultEmpClass)) { ?>
						<option value="<?php echo $rsEmpClass['EmpClassID']; ?>"><?php echo $rsEmpClass['EmpClassName']; ?></option>
					<?php }; ?>
				</select>
			</td>
		</tr>
		<tr>
			<td>BCS Batch:</td>
			<td style="width:290px">
				<select name="cboBSCBatch" style="width:250px">
					<?php
						$sqlBCSBatch		= "SELECT * FROM hrtbcsbatch";
						$resultBCSBatch		= mysqli_query($conn, $sqlBCSBatch);
		
						while ($rsBCSBatch	= mysqli_fetch_array($resultBCSBatch)) { ?>
						<option value="<?php echo $rsBCSBatch['BatchID']; ?>"><?php echo $rsBCSBatch['BatchName']; ?></option>
					<?php }; ?>
				</select>
			</td>
			<td>Entry Pay Scale:</td>
			<td>
			<select name="cboPayScale" style="width:250px">
				<?php
					$sqlPayScale	= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
					$resultPayScale	= mysqli_query($conn, $sqlPayScale);
	
					while ($rsPayScale = mysqli_fetch_array($resultPayScale)) { ?>
					<option value="<?php echo $rsPayScale['PayScaleID']; ?>"><?php echo $rsPayScale['PayScaleName']; ?></option>
				<?php }; ?>
			</select>
			</td>
		</tr>
		<tr>
			<td>Entry Designation:</td>
			<td>
			<?php
				$sqlDesignation		= "SELECT * FROM hrtdesignation";
				$resultDesignation	= mysqli_query($conn, $sqlDesignation);
				$listItems="";

				while ($rsDesignation = mysqli_fetch_array($resultDesignation)) 
				{ 
					$listItems = $listItems."<option value='".$rsDesignation['DesignationID']."'>".$rsDesignation['DesignationName']."</option>";
				}
			?>
			<select name="cboEntryDesignation" style="width:250px">
				<?php echo $listItems; ?>
			</select>
			</td>
			<td>Current Desig.:</td>
			<td>
			<select name="cboCurrentDesignation" style="width:250px">
				<?php echo $listItems; ?>
			</select>
			</td>			
		</tr>
		<tr>			
			<td valign="top" colspan="2">
			<!-- Service history -->
			<!-- Table 03 :: Start -->
				<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:400px; border-collapse:collapse">
				<tr bgcolor="#CCCCCC" style="font-weight:bold">
					<td>Service History</td>
					<td>Memo No.</td>
					<td>Date</td>
					<td>Exempted</td>
				</tr>
				<tr>
					<td>1st Recruitment:</td>
					<td><input type="text" name="txtRecruitementMemoNo" maxlength="50" border="1" style="width:100px" /></td>
					<td><input type="text" name="txtRecruitementDate" id="txtRecruitementDate" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtRecruitementDate'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center">&nbsp;</td>
				</tr>
				<tr>
					<td>Confirmation:</td>
					<td><input type="text" name="txtConfMemoNo" maxlength="50" border="1" style="width:100px" /></td>
					<td><input type="text" name="txtConfDate" id="txtConfDate" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtConfDate'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkConfExempted" /></td>
				</tr>
				<tr>
					<td>Selection Grade 1:</td>
					<td><input type="text" name="txtSelGrade1MemoNo" maxlength="50" border="1" style="width:100px" /></td>
					<td><input type="text" name="txtSelGrade1Date" id="txtSelGrade1Date" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtSelGrade1Date'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkSelGrade1Exempted" /></td>
				</tr>
				<tr>
					<td>Senior Scale:</td>
					<td><input type="text" name="txtSeniorScaleMemoNo" maxlength="50" border="1" style="width:100px" /></td>
					<td><input type="text" name="txtSeniorScaleMemoNoDate" id="txtSeniorScaleMemoNoDate" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtSeniorScaleMemoNoDate'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkSeniorScaleExempted" /></td>
				</tr>
				<tr>
					<td>Selection Grade 2:</td>
					<td><input type="text" name="txtSelGrade2MemoNo" maxlength="50" border="1" style="width:100px" /></td>
					<td><input type="text" name="txtSelGrade2Date" id="txtSelGrade2Date" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtSelGrade2Date'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
					<td align="center"><input type="checkbox" name="chkSelGrade2Exempted" /></td>
				</tr>
				</table>
			<!-- Table 03 :: End -->			
			</td>
			<td valign="top" colspan="2">
			<!-- Table 02 :: Start -->
				<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:323px; border-collapse:collapse">
				<tr bgcolor="#CCCCCC" style="font-weight:bold">
					<td>Recruitment History</td>
					<td>Date</td>
				</tr>
				<tr>
					<td>Govt. Service (Adhoc):</td>
					<td><input type="text" name="txtGovtServiceAdhoc" id="txtGovtServiceAdhoc" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtGovtServiceAdhoc'); return false;"><img src="images/calendar.png" border="0"></a></td>
				</tr>
				<tr>
					<td>Govt. Service (PSC):</td>
					<td><input type="text" name="txtGovtServicePSC" id="txtGovtServicePSC" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtGovtServicePSC'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
				</tr>
				<tr>
					<td>Work Charge:</td>
					<td><input type="text" name="txtWorkCharge" id="txtWorkCharge" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtWorkCharge'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
				</tr>
				<tr>
					<td>Gazetted:</td>
					<td><input type="text" name="txtGazetted" id="txtGazetted" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtGazetted'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
				</tr>
				<tr>
					<td>Encadrement:</td>
					<td><input type="text" name="txtEncadrement" id="txtEncadrement" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtEncadrement'); return false;"><img src="images/calendar.png" border="0"></a>
					</td>
				</tr>
				<tr>
					<td>National Seniority:</td>
					<td><input type="text" name="txtNationalSeniority" id="txtNationalSeniority" border="1" style="width:70px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtNationalSeniority'); return false;"><img src="images/calendar.png" border="0"></a></td>
				</tr>
				</table>
			<!-- Table 02 :: End -->
			</td>
		</tr>		
		<tr>
		<td colspan="2">&nbsp;</td>
		<td colspan="2" align="center">
			<input type="submit" name="btnInsert" value="Save" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
	</table>
	<!-- Table 01 :: End -->
	</form>
	<tr><td colspan="4" align="center">&nbsp;</td></tr>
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
