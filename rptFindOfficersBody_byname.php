<form name="frmPublicationType" action="rptFindOfficers_byname.php" method="post">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Find Officers and Posting</td></tr>
	</table>

	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:410px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Find Officers:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">		
		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1) echo "checked='checked'";?> /></td>
			<td style="width:150px"><b>By Part Name:</b></td>
			<td style="width:200px"><input type="text" name="txtPartName" size="30" maxlength="32" value="<?php echo $_POST['txtPartName']; ?>" onfocus="selRadio(0);" />
			</td>
		</tr>
		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="2" <?php if($_POST['rdoChoice']==2) echo "checked='checked'";?> /></td>
			<td><b>By Office Name:</b></td>
			<td><input type="text" name="txtOffice" size="30" maxlength="32" value="<?php echo $_POST['txtOffice']; ?>" onfocus="selRadio(1);" />
			</td>
		</tr>
		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="3" <?php if($_POST['rdoChoice']==3) echo "checked='checked'";?> /></td>
			<td><b>By Designation:</b></td>
			<td>
				<select name="cboDesignation" style="width:215px" onfocus="selRadio(2);">
				<?php
					$sqlDesignation		= "SELECT DesignationID, DesignationName FROM hrtdesignation Where DesignationID between 1 AND 7 ORDER BY OrderID";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) 
					{ 
				?>
				<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['cboDesignation']==$rsDesignation['DesignationID']) echo "selected";?> /><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>
		<tr class="HiRow">
			<td><input type="checkbox" name="chkStatus" value="1" <?php if($_POST['chkStatus']==1) echo "checked='checked'";?> /></td>
			<td><b>Current officers only</b></td>
			<td>
				<select name="cboClass" style="width:80px" >
                <option value="0" <?php if($_POST['cboClass']==0) echo "selected";?>>All</option>
					<option value="2" <?php if($_POST['cboClass']==2) echo "selected";?>>Class 1</option>
					<option value="3" <?php if($_POST['cboClass']==3) echo "selected";?>>Class 2</option>
				</select>
			</td>
		</tr>
		<tr>
			<td colspan="2">&nbsp;</td>
			<td align="left"><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td>
		</tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>
<?php 
	//if search button is clicked only then the resuly will be displayed
	if($_POST['btnSearch'] != "") {	
		$sqlString = "SELECT 
								hrpersonnel.EmpID,
								hrpersonnel.GradationNo,
								hrpersonnel.FullName,
								hrtdesignation.DesignationName,
								hrtdesignation.DesignationID,
								hrtpost.PostName,
								hrtoffice.OfficeName,
								hrofficial.JobStatusID
						
							FROM hrpersonnel
							INNER JOIN hrofficial ON hrofficial.EmpID=hrpersonnel.EmpID
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
							LEFT JOIN hrtpost ON hrtpost.EmpID=hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID=hrtpost.OfficeID";
		
		if($_POST['rdoChoice']==1) //search by part name
		{
			$sqlString = $sqlString." WHERE hrpersonnel.FullName LIKE '%".$_POST['txtPartName']."%'";
		}
		
		if($_POST['rdoChoice']==2) //search by office/district
		{
			$sqlString = $sqlString." WHERE hrtoffice.OfficeName LIKE '%".$_POST['txtOffice']."%'";
		}
		
		if($_POST['rdoChoice']==3) //search by designation
		{
			$sqlString = $sqlString." WHERE hrofficial.CurrentDesignationID = ".$_POST['cboDesignation'];
		}
		
		//checking whether to search among current officers
		if($_POST['chkStatus']==1)
			$sqlString = $sqlString." AND hrofficial.JobStatusID = 1";
		
		//adding class id
		if($_POST['cboClass']==0) 
		{
		$sqlString = $sqlString . " AND hrofficial.ClassID IN (2,3)";
		}
		else 
		{
		$sqlString = $sqlString . " AND hrofficial.ClassID = " . $_POST['cboClass'];
		}
		
		//adding sorting sql
		$sqlString = $sqlString." ORDER BY hrpersonnel.FullName ASC";
		
		$resultVacantSince	= mysqli_query($conn, $sqlString);
?>
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold" bordercolor="#FFFFFF">
		<td colspan="5" align="center" height="10"></td>
	</tr>
	<tr bgcolor="#999999" style="font-weight:bold">
    <td style="width:50px;">ID</td>
		<td style="width:50px">Grad.</td>
		<td style="width:170px">Full Name</td>
		<td style="width:170px">Current Designation</td>
		<td style="width:170px">Current Post</td>
		<td>Posting</td>
	</tr>
	<?php
		while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
	 ?>
	 	<tr>
        <td valign="top"><?php echo $rsVacantSince['EmpID']; ?></td>
			<td valign="top"><?php echo $rsVacantSince['GradationNo']; ?></td>
			<td valign="top"><?php echo "<a href='rptOfficersProfile.php?i=".$rsVacantSince['EmpID']."'>".$rsVacantSince['FullName']."</a>"; ?></td>
			<td valign="top"><?php echo $rsVacantSince['DesignationName']; ?></td>
			<td valign="top">
			<?php
			//if($rsVacantSince['JobStatusID']>=2 and $rsVacantSince['JobStatusID']<=4)
			  	switch ($rsVacantSince['JobStatusID']) {
				case 2:
					echo "Retired";
					break;
				case 3:
					echo "Resigned";
					break;
				case 4:
					echo "Terminated";
					break;
				case 9:
					echo "Self Retired";
					break;
				case 10:
					echo "Migrated to Different Cadre";
					break;
				default:
					echo $rsVacantSince['PostName']; 
}
			
			?>
			</td>
			<td valign="top"><?php echo $rsVacantSince['OfficeName']; ?></td>
		</tr>
	<?php } ?>
</table>
<?php 
} // end of btnSearch
?>
