<?php
	if($_POST['btnSearch'] != "") {
		if($_SESSION['sessUserType'] == 1 || $_SESSION['sessUserType'] == 5) {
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
		$sqlPersonnelUpd	= "SELECT EmpID FROM hrpersonnel WHERE EmpID=".$_SESSION['sessEmpID'];
		$resultPersonnelUpd	= mysqli_query($conn, $sqlPersonnelUpd);
		$rsPersonnelUpd		= mysqli_fetch_array($resultPersonnelUpd);
		$strUpdateAddress	= "generalInfoUpdate.php?updateid=".$rsPersonnelUpd['EmpID'];

		header('Location: '.$strUpdateAddress);
	}
?>
<style type="text/css">
input { margin-bottom:5px; padding:2px; }
select { margin-bottom:5px; padding:2px; }
textarea { margin-bottom:5px; }
</style>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>General Information:</td></tr>
	</table>
</td></tr>

<?php include("setgradationempty.php"); ?>


<tr><td>&nbsp;</td></tr>

<tr><td>
	<form name="frmGeneralInformation" action="generalInfoBodyInsertAction.php" enctype="multipart/form-data" method="post" onSubmit="return checkEmpty();">
	<input type="hidden" name="hdnArray" id="hdnGradationNo" value="<?php echo $arrayGradationNo; ?>">
	<!-- Table 02 :: START -->
	<table align="left" cellpadding="0" cellspacing="0" border="0" style="width:810px">
	<tr><td valign="top" style="width:600px">
	<!-- Table 03 :: START -->
		<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
		
        <?php if($_SESSION['sessUserType']!=5) {?>
        <tr>
			<td style="width:115px">&nbsp;Gradation No.:</td>
			<td style="width:485px"><input type="text" name="txtGradationNo" maxlength="100" border="1" style="width:100px" /></td>
            </tr>
            
            <tr>
            <td>&nbsp;Order ID</td><td><input type="text" name="OrderID" maxlength="100" border="1" style="width:100px" /></td>
			</tr>
            
            <tr>
            <td>&nbsp;EM/Civil</td><td><input type="radio" name="ce" value="1" />Civil &nbsp;&nbsp;&nbsp; <input type="radio" name="ce" value="2" />E/M</td>
			</tr>
            <?php } ?>
		<tr>
			<td>&nbsp;Full Name:</td>
			<td><input type="text" name="txtFullName" maxlength="1000" border="1" style="width:450px" /></td>
		</tr>
       <tr>
			<td>&nbsp;Name In Bangla:</td>
			<td><input type="text" name="txtFullNameBn" maxlength="1000" border="1" style="width:450px"/></td>
		</tr>
		<tr>
			<td>&nbsp;Father's Name:</td>
			<td><input type="text" name="txtFatherName" maxlength="255" border="1" style="width:450px" /></td>
		</tr>
		<tr>
			<td>&nbsp;Mother's Name:</td>
			<td><input type="text" name="txtMotherName" maxlength="255" border="1" style="width:450px" /></td>
		</tr>

		<tr><td colspan="2">
			<!-- Innser Table :: START -->
			<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
			<tr>
				<td style="width:110px">&nbsp;National ID:</td>
				<td style="width:180px"><input type="text" name="txtNationalID" maxlength="100" border="1" style="width:142px" /></td>
				<td style="width:110px">Date of Birth:</td>
				<td style="width:180px"><input type="text" name="txtDateOfBirth" id="txtDateOfBirth" border="1" value="" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfBirth'); return false;"><img src="images/calendar.png" border="0"></a>
				</td>
			</tr>
			<tr>
				<td style="width:110px">&nbsp;Home District:</td>
				<td style="width:180px">
				<select name="cboDistrict" style="width:145px">
				<?php
					$sqlDistrict	= "SELECT * FROM hrtdistrict";
					$resultDistrict	= mysqli_query($conn, $sqlDistrict);
	
					while ($rsDistrict = mysqli_fetch_array($resultDistrict)) { ?>
					<option value="<?php echo $rsDistrict['DistrictID']; ?>"><?php echo $rsDistrict['DistrictName']; ?></option>
				<?php }; ?>
				</select>
				</td>
				<td>Gender:</td>
				<td>
				<select name="cboGender" style="width:145px">
				<?php
					$sqlSex		= "SELECT * FROM hrtsex";
					$resultSex	= mysqli_query($conn, $sqlSex);
	
					while ($rsSex = mysqli_fetch_array($resultSex)) { ?>
					<option value="<?php echo $rsSex['SexID']; ?>"><?php echo $rsSex['SexName']; ?></option>
				<?php }; ?>
				</select>
				</td>
			</tr>
			<tr>
				<td>&nbsp;Religion:</td>
				<td>
				<select name="cboReligion" style="width:145px">
				<?php
					$sqlReligion	= "SELECT * FROM hrtreligion";
					$resultReligion	= mysqli_query($conn, $sqlReligion);
	
					while ($rsReligion = mysqli_fetch_array($resultReligion)) { ?>
					<option value="<?php echo $rsReligion['ReligionID']; ?>"><?php echo $rsReligion['ReligionName']; ?></option>
				<?php }; ?>
				</select>
				</td>
				<td>Marital Status:</td>
				<td>
				<select name="cboMaritalStatus" style="width:145px">
				<?php
					$sqlMaritalStatus	= "SELECT * FROM hrtmaritalstatus";
					$resultMaritalStatus	= mysqli_query($conn, $sqlMaritalStatus);
	
					while ($rsMaritalStatus = mysqli_fetch_array($resultMaritalStatus)) { ?>
					<option value="<?php echo $rsMaritalStatus['MaritalStatusID']; ?>"><?php echo $rsMaritalStatus['MaritalStatusName']; ?></option>
				<?php }; ?>
				</select>
				</td>
			</tr>
			<tr>
				<td>&nbsp;Blood Group:</td>
				<td>
				<select name="cboBloodGroup" style="width:145px">
				<?php
					$sqlBloodGroup	= "SELECT * FROM hrtbloodgroup";
					$resultBloodGroup	= mysqli_query($conn, $sqlBloodGroup);
	
					while ($rsBloodGroup = mysqli_fetch_array($resultBloodGroup)) { ?>
					<option value="<?php echo $rsBloodGroup['BloodGroupID']; ?>"><?php echo $rsBloodGroup['BloodGroupName']; ?></option>
				<?php }; ?>
				</select>
				</td>
				<td>Select Image:</td>
				<td><input type="file" name="txtImage" border="1" size="10" /></td>
			</tr>
			</table>
			<!-- Innser Table :: END -->
		</td></tr>
		</table>
		<!-- Table 03 :: END -->
		</td>
		<td align="left" valign="top">
			<img src="images/PP/PP.gif" width="150px" height="200px" border="1px" title="Photograph" />
		</td>
		</tr>
	</table>
	<!-- Table 02 :: END -->
</td></tr>

<tr><td>
	<!-- Table 04 :: START -->
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
    
		<tr>
			<td>&nbsp;Phone (Res.):</td>
			<td><input type="text" name="txtPhoneResidence" maxlength="250" border="1" style="width:240px" /></td>
			<td>Phone (Mobile):</td>
			<td><input type="text" name="txtPhoneMobile" maxlength="250" border="1" style="width:240px" /></td>
		</tr>
        
		<tr>
			<td valign="top" style="width:115px">&nbsp;Present Address:</td>
			<td style="width:290px"><textarea name="txtPresentAddress" rows="2" style="width:240px"></textarea></td>
			<td valign="top" style="width:115px">
				Permanent Addr:
                </td>
			<td style="width:290px">
				<textarea name="txtPermanentAddress" rows="2" style="width:240px"></textarea>
				<!-- <input type="text" name="txtPermanentPO" maxlength="250" border="1" style="width:240px" />-->
			</td>
		</tr>


		<!--<tr>
			<td valign="top" style="width:115px">&nbsp;Thana:</td>
			<td style="width:290px"><input type="text" name="txtPresentThana" maxlength="250" border="1" style="width:240px" /></td>
			<td valign="top" style="width:115px">&nbsp;Thana:</td>
			<td style="width:290px"><input type="text" name="txtPermanentThana" maxlength="250" border="1" style="width:240px" /></td>
		</tr> -->
		<tr>
			<td valign="top" style="width:115px">&nbsp;District:</td>
			<td style="width:290px">
				<select name="cboPresentDistrict" style="width:245px">
				<?php
					$sqlDistrict1	= "SELECT * FROM hrtdistrict";
					$resultDistrict1	= mysqli_query($conn, $sqlDistrict1);
	
					while ($rsDistrict1 = mysqli_fetch_array($resultDistrict1)) { ?>
					<option value="<?php echo $rsDistrict1['DistrictID']; ?>"><?php echo $rsDistrict1['DistrictName']; ?></option>
				<?php }; ?>
				</select>
			</td>
			<td valign="top" style="width:115px">&nbsp;District:</td>
			<td style="width:290px">
				<select name="cboPermanentDistrict" style="width:245px">
				<?php
					$sqlDistrict2	= "SELECT * FROM hrtdistrict";
					$resultDistrict2	= mysqli_query($conn, $sqlDistrict2);
	
					while ($rsDistrict2 = mysqli_fetch_array($resultDistrict2)) { ?>
					<option value="<?php echo $rsDistrict2['DistrictID']; ?>"><?php echo $rsDistrict2['DistrictName']; ?></option>
				<?php }; ?>
				</select>
			</td>
		</tr>


		
		<tr>
        <td>&nbsp;Email (Official):</td>
			<td><input type="text" name="txtOffEmail" maxlength="255" border="1" style="width:240px" /></td>
            
			
			<td>E-TIN No.:</td>
			<td><input type="text" name="txtTaxID" maxlength="255" border="1" style="width:240px" /></td>
		</tr>
        
        
        <tr>
        <td>&nbsp;Email (Personal):</td>
        <td><input type="text" name="txtEmail" maxlength="255" border="1" style="width:240px" /></td>	
		</tr>
        
        
		<tr>
			<td colspan="2">&nbsp;I am currently availing Govt. Accommodation: <input type="checkbox" name="rdoGovtAccomodation" /></td>
			<td colspan="2">I am a Freedom Fighter: <input type="checkbox" name="rdoFreedomFighter" /> 
            <br />I am a Child of Freedom Fighter: <input type="checkbox" name="rdoChildFreedomFighter" />
            <br />I am a Grandchild of Freedom Fighter: <input type="checkbox" name="rdoGrandchildFreedomFighter" />
            </td>
            
		</tr>
        
        <tr><td colspan="4">&nbsp;</td></tr>
		<tr><td colspan="4" align="center">
			<input type="submit" name="btnInsert" value="Save" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
	</table>
	<!-- Table 04 :: END -->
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
