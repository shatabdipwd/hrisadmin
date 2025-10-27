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

<?php if($_SESSION['sessUserType'] !=5) { ?>
<tr><td>
	<form name="frmEmployeeSearch" action="allInfo.php" method="post" onSubmit="return checkEmptyGradation();">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>
		<?php } ?>

		<tr bgcolor="#FFFF99">
			<td align="center">
			<b>Enter Gradation No.:</b>
			<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="<?php echo $_SESSION['sessGradationNo']; ?>" />&nbsp;
			<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
			<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
			</td>
		</tr>
	</table>
	</form>
</td></tr>
<?php } else { ?>

<tr><td>
	
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#CC0000"><td align="center"><font color="#FFFF99"><b>Please select an employee first</b></font></td></tr>

		
	</table>
	
</td></tr>


<?php } ?>


<tr><td>
<?php
	if(isset($_REQUEST['updateid'])) {
		$iUpdateID = $_REQUEST['updateid'];
	} else {
		$iUpdateID = $_SESSION['sessEmpID'];
	}
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlPersonnelUpd	= "SELECT * FROM hrpersonnel WHERE EmpID=".$_SESSION['UpdateID'];
	$resultPersonnelUpd	= mysqli_query($conn, $sqlPersonnelUpd);
	$rsPersonnelUpd		= mysqli_fetch_array($resultPersonnelUpd);
?>
	<form name="frmGeneralInformation" action="allInfoUpdateBodyAction.php" enctype="multipart/form-data" method="post" onSubmit="return checkEmpty();">
	<!-- Table 02 :: START -->
	<table align="left" cellpadding="0" cellspacing="0" border="0" style="width:810px">
	<tr><td valign="top" style="width:600px">
	<!-- Table 03 :: START -->
		<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
		<?php if($_SESSION['sessUserType']==5 || $_SESSION['sessUserType']==6) {?>
        <input type="hidden" name="txtGradationNo" value="<?php echo $rsPersonnelUpd['GradationNo']; ?>" />
        <input type="hidden" name="OrderID" value="<?php echo $rsPersonnelUpd['OrderID']; ?>" />
        <input type="hidden" name="ce" value="<?php echo $rsPersonnelUpd['ce']; ?>" />
        <?php } else {?>
        <tr>
			<td style="width:115px">&nbsp;Gradation No.:</td>
			<td style="width:485px"><input type="text" name="txtGradationNo" maxlength="100" border="1" style="width:100px" value="<?php echo $rsPersonnelUpd['GradationNo']; ?>" readonly="readonly" /></td>
		</tr>
        
        
              
        <td style="padding:5px 0px;">&nbsp;EM/Civil</td><td style="padding:5px 0px;"><input type="radio" name="ce" value="1" <?php if($rsPersonnelUpd['ce']==1) echo "checked";?>/>Civil &nbsp;&nbsp;&nbsp; <input type="radio" name="ce" value="2" <?php if($rsPersonnelUpd['ce']==2) echo "checked";?>/>E/M&nbsp;&nbsp;&nbsp; <input type="radio" name="ce" value="3" <?php if($rsPersonnelUpd['ce']==3) echo "checked";?>/>Others</td>
        <?php } ?>
        
		<tr>
			<td>&nbsp;Full Name:</td>
			<td><input type="text" name="txtFullName" maxlength="1000" border="1" style="width:450px" value="<?php echo $rsPersonnelUpd['FullName']; ?>" /></td>
		</tr>
        
        
        <tr>
			<td>&nbsp;Name In Bangla:</td>
			<td><input type="text" name="txtFullNameBn" maxlength="1000" border="1" style="width:450px" value="<?php echo $rsPersonnelUpd['FullNameBn']; ?>" /></td>
		</tr>
        
        
		

		<tr><td colspan="2">
			<!-- Innser Table :: START -->
			<table cellpadding="0" cellspacing="0" border="0" style="width:600px">
			<tr>
			
			</tr>
			
			</table>
			<!-- Innser Table :: END -->
		</td></tr>
		</table>
		<!-- Table 03 :: END -->
		</td>
		
		</tr>
	</table>
	<!-- Table 02 :: END -->
</td></tr>

<tr><td>
	<!-- Table 04 :: START -->
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
		<tr>
			<td style="width:110px">&nbsp;National ID:</td>
				<td style="width:180px"><input type="text" name="txtNationalID" maxlength="255" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['NationalID']; ?>" /></td>
			<td>Phone (Mobile):</td>
			<td><input type="text" name="txtPhoneMobile" maxlength="250" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['PhoneMobile']; ?>" /></td>
		</tr>

<tr>
<td>&nbsp;Email (Official):</td>
<td><input type="text" name="txtOffEmail" maxlength="255" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['OffEmail']; ?>" /></td>
<td>&nbsp;Email (personal):</td>
<td><input type="text" name="txtEmail" maxlength="255" border="1" style="width:240px" value="<?php echo $rsPersonnelUpd['Email']; ?>" /></td>
</tr>

        <tr><td colspan="4">&nbsp;</td></tr>
		
	</table>
	<!-- Table 04 :: END -->
	
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>

<table>

<tr class="HiRow">
			
			<td style="width:150px">Select Zone:</td>
			<td style="width:280px">
				<!--<select name="zone" id="zone"  style="width:270px" onchange="loadcircle(this.value)" onfocus="selRadio(2);">-->
                <select name="zone" id="zone"  style="width:270px" onfocus="listPosts(this.value)" onchange="listPosts(this.value)">
                <option value="">Select Zone Office</option>
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE hrtoffice.IsShow=1 AND hrtoffice.IsActive=1 AND ZoneID=0 AND CircleID=0 AND DivisionID=0 AND hrtoffice.OfficeID NOT IN (1,165,679,604) ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn,$sqlZone);
	
					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<!--<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['zone']==$rsZone['OfficeID']) echo "selected";?>><?php echo $rsZone['OfficeName']; ?></option> -->
                    
                    <option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['zone']==$rsZone['OfficeID']) echo "selected";?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr> -->
        
        
        <tr class="HiRow">
			
			<td>Select Circle:</td>
			<td>
            <div id="circle">
				<!--<select name="circle" id="circle" style="width:270px"  onchange="loaddivision(this.value)" onfocus="selRadio(3);">-->
                <select name="circle" id="circle" style="width:270px"  onfocus="listPosts(this.value)" onchange="listPosts(this.value)">
                <option value="">Select Circle Office</option>
				<?php
				if($_POST['zone']) { $wherezone.='AND hrtoffice.ZoneID='.$_POST['zone']; } else {$wherezone.=''; } 
					$sqlCircle= "SELECT hrtoffice.OfficeID, hrtoffice.OfficeName
						FROM hrtoffice
						WHERE
						hrtoffice.ZoneID NOT IN (0, 165)
						AND
						hrtoffice.IsShow = 1
						AND
						hrtoffice.OfficeID NOT IN (542, 598, 577, 10, 576, 39, 40, 41, 172, 173, 174, 175, 475)
						".$wherezone."
						ORDER BY hrtoffice.OfficeName ASC";
					$resultCircle	= mysqli_query($conn,$sqlCircle);
	
					while ($rsCircle = mysqli_fetch_array($resultCircle)) { ?>
					<option value="<?php echo $rsCircle['OfficeID']; ?>" <?php if($_POST['circle']==$rsCircle['OfficeID']) echo "selected";?>><?php echo $rsCircle['OfficeName']; ?></option>
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>

		

		<tr class="HiRow">
			
			<td>Select Division:</td>
			<td>
            <div id="division">
				<!--<select name="division" id="division" style="width:270px" onchange="loadsubdivision(this.value)" onfocus="selRadio(4);"> -->
                <select name="division" id="division" style="width:270px" onfocus="listPosts(this.value)" onchange="listPosts(this.value)">
                <option value="">Select Division Office</option>
				<?php
		if($_POST['circle']) { $wherecircle.='AND hrtoffice.CircleID='.$_POST['circle']; } else {$wherecircle.=''; }
		$sqlDivision	= "SELECT hrtoffice.OfficeID, hrtoffice.OfficeName 
		FROM hrtoffice 
		WHERE hrtoffice.CircleID!=0 
		AND hrtoffice.IsShow = 1 
		AND hrtoffice.CircleID NOT IN (0, 166, 168, 475)
		".$wherecircle."
		ORDER BY hrtoffice.OfficeName ASC";
					$resultDivision	= mysqli_query($conn,$sqlDivision);
	
					while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['division']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>



<tr class="HiRow">
			
			<td>Select Sub-Division:</td>
			<td>
            <div id="subdivision">
				<!--<select name="subdivision" style="width:270px" onfocus="listPosts(this.value)" onchange="listPosts(this.value)">-->
                <select name="OfficeID" style="width:270px" onfocus="listPosts(this.value)" onchange="listPosts(this.value)">
                <option value="">Select Sub-Division Office</option>
				<?php
		if($_POST['division']) { $wherecircle.='AND hrtoffice.DivisionID='.$_POST['division']; } else {$wherecircle.=''; }
		$sqlDivision	= "SELECT hrtoffice.OfficeID, hrtoffice.OfficeName 
		FROM hrtoffice 
		WHERE hrtoffice.DivisionID!=0
		AND hrtoffice.OfficeName!=''
		AND hrtoffice.IsShow = 1 
		".$wherecircle."
		ORDER BY hrtoffice.OfficeName ASC";
					$resultDivision	= mysqli_query($conn,$sqlDivision);
	
					while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['division']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
                   
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>
      

<tr class="HiRow"> <td colspan="2">
<div id="holderPosts"></div>
</td></tr>


<tr><td colspan="4" align="center">
			<input type="submit" name="btnUpdate" value="Update" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
        
         </table>
         
   </form>       

