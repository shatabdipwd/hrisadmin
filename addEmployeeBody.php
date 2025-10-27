<style type="text/css">
input { margin-bottom:5px; padding:2px; }
select { margin-bottom:5px; padding:2px; }
textarea { margin-bottom:5px; }
</style>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>New Employee Information:</td></tr>
	</table>
</td></tr>

<?php //include("setgradationempty.php"); ?>


<tr><td>&nbsp;</td></tr>

<tr><td>
	<form name="frmGeneralInformation" action="employeeInsert.php" enctype="multipart/form-data" method="post" onSubmit="return checkEmpty();">
	<input type="hidden" name="hdnArray" id="hdnGradationNo" value="<?php echo $arrayGradationNo; ?>">
	<!-- Table 02 :: START -->
	<table align="left" cellpadding="0" cellspacing="0" border="0" style="width:810px">
	<tr><td valign="top" style="width:600px">
	<!-- Table 03 :: START -->
		<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
		<!--
        <tr>
			<td style="width:115px">&nbsp;Gradation No.:</td>
			<td style="width:485px"><input type="text" name="txtGradationNo" maxlength="100" border="1" style="width:100px" /></td>
            </tr>
            
            <tr>
            <td>&nbsp;Order ID</td><td><input type="text" name="OrderID" maxlength="100" border="1" style="width:100px" /></td>
			</tr>
            
            <tr>
            <td>&nbsp;EM/Civil</td><td><input type="radio" name="ce" value="1" />Civil &nbsp;&nbsp;&nbsp; <input type="radio" name="ce" value="2" />E/M</td>
			</tr>-->
            
		<tr>
			<td>&nbsp;Full Name:</td>
			<td><input type="text" name="txtFullName" maxlength="1000" border="1" style="width:450px" /></td>
		</tr>
        
        <tr>
			<td>&nbsp;Name In Bangla:</td>
			<td><input type="text" name="txtFullNameBn" maxlength="1000" border="1" style="width:450px" /></td>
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
    
		<!--<tr>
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
			</td>
		</tr>


		<!--<tr>
			<td valign="top" style="width:115px">&nbsp;Thana:</td>
			<td style="width:290px"><input type="text" name="txtPresentThana" maxlength="250" border="1" style="width:240px" /></td>
			<td valign="top" style="width:115px">&nbsp;Thana:</td>
			<td style="width:290px"><input type="text" name="txtPermanentThana" maxlength="250" border="1" style="width:240px" /></td>
		</tr> -->
		<!--<tr>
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
            
		</tr> -->
        <tr><td colspan="4">&nbsp;</td></tr>
        
        <tr>
			<td style="width:115px">Class:</td>
			<td style="width:290px">
				<select name="cboEmpClass" style="width:250px">
				<!-- Restricting unauthorized editing of Emp Class -->
					<?php
						$sqlEmpClass = "SELECT * FROM hrtempclass WHERE EmpClassID IN (4,5)";
						$resultEmpClass		= mysqli_query($conn, $sqlEmpClass);
		
						while ($rsEmpClass	= mysqli_fetch_array($resultEmpClass)) { ?>
						<option value="<?php echo $rsEmpClass['EmpClassID']; ?>"><?php echo $rsEmpClass['EmpClassName']; ?></option>
					<?php }; ?>
				</select>
			</td>
            
            <td>Grade:</td>
			<td>
			<select name="cboEmpGradeID" style="width:250px">
				<?php
					$sqlgrade	= "SELECT * FROM hrtempgrade ORDER BY EmpGradeID";
					$resultgrade = mysqli_query($conn, $sqlgrade);
					while ($rsgrade = mysqli_fetch_array($resultgrade)) {  ?>
					<option value="<?php echo $rsgrade['EmpGradeID']; ?>" <?php if($rsOfficialUpd['GradeID'] == $rsgrade['EmpGradeID']) echo "selected" ?> ><?php echo 'Grade '.$rsgrade['EmpGradeName']; ?></option>
				<?php  }; ?>
			</select>
			</td>
            
		</tr>
        
      
		<tr>
			<td>Entry Designation:</td>
			<td>
			<select name="cboEntryDesignation" style="width:250px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation where hrtdesignation.class IN (4,5) order by OrderID ASC";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>"><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php }; ?>
			</select>
			</td>
			<td>Current Desig.:</td>
			<td>
			<select name="cboCurrentDesignation" style="width:250px">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation where hrtdesignation.class IN (4,5) order by OrderID ASC";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>"><?php echo $rsDesignation['DesignationName']; ?></option>
				<?php }; ?>
			</select>
			</td>			
			</tr>
            
            <tr>
            <td>Entry Pay Scale:</td>
			<td>
			<select name="cboPayScale" style="width:250px">
				<?php
					$sqlPayScale	= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
					$resultPayScale	= mysqli_query($conn, $sqlPayScale);
	
					while ($rsPayScale = mysqli_fetch_array($resultPayScale)) { ?>
					<option value="<?php echo $rsPayScale['PayScaleID']; ?>" <?php if($rsOfficialUpd['EntryPayScaleID'] == $rsPayScale['PayScaleID']) echo "selected" ?> ><?php echo $rsPayScale['PayScaleName']; ?></option>
				<?php }; ?>
			</select>
			</td>
            
            <td>Job Status:</td>
			<td>
			<select name="cboEmpTypeID" style="width:250px">
				<?php
					$sqlemptype	= "SELECT * FROM hrtemptype ORDER BY EmpTypeID";
					$resultemptype	= mysqli_query($conn, $sqlemptype);
	
					while ($rsemptype = mysqli_fetch_array($resultemptype)) { ?>
					<option value="<?php echo $rsemptype['EmpTypeID']; ?>"><?php echo $rsemptype['EmpTypeName']; ?></option>
				<?php }; ?>
			</select>
			</td>
            </tr>
            
            
            <tr>
            <td>Office Name:</td>
			<td>
			<select name="OfficeID" style="width:250px;">
            <?php $query_circle="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.OfficeID ='".$_SESSION['OfficeID']."'";
			$result_circle=mysqli_query($conn, $query_circle) or die(mysqli_error($conn));
			while($row_circle=mysqli_fetch_array($result_circle))
			{?>
            <option value="<?php echo $row_circle['OfficeID']; ?>"><?php echo $row_circle['OfficeName']; ?></option>
			<?php }
			
			$query_division="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			INNER JOIN
			(
			SELECT
			hrtoffice.OfficeID
			FROM hrtoffice
			WHERE hrtoffice.OfficeID ='".$_SESSION['OfficeID']."'
			) Circles ON Circles.OfficeID = hrtoffice.CircleID
			WHERE hrtoffice.IsShow=1
			ORDER BY hrtoffice.OfficeName";
			$result_division=mysqli_query($conn, $query_division) or die(mysqli_error($conn));
			while($row_division=mysqli_fetch_array($result_division))
			{?>
            <option value="<?php echo $row_division['OfficeID']; ?>"><?php echo $row_division['OfficeName']; ?></option>
                <?php
			}
			?>
			</select>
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
