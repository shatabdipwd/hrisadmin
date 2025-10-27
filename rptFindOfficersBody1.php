<form name="frmPublicationType" action="rptFindOfficers.php" method="post">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Report: Find Officers and Posting</td></tr>
	</table>

	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Find Officers:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">		
		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1) echo "checked='checked'";?> /></td>
			<td style="width:120px"><b>By Part Name:</b></td>
			<td style="width:200px"><input type="text" name="txtPartName" size="30" maxlength="32" value="<?php echo $_POST['txtPartName']; ?>" onfocus="selRadio(0);" />
			</td>
		</tr>
		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="2" <?php if($_POST['rdoChoice']==2) echo "checked='checked'";?> /></td>
			<td><b>By Office/District:</b></td>
			<td><input type="text" name="txtOffice" size="30" maxlength="32" value="<?php echo $_POST['txtOffice']; ?>" onfocus="selRadio(1);" />
			</td>
		</tr>
		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="3" <?php if($_POST['rdoChoice']==3) echo "checked='checked'";?> /></td>
			<td><b>By Designation:</b></td>
			<td>
				<select name="cboDesignation" style="width:215px" onfocus="selRadio(2);">
				<?php
					$sqlDesignation		= "SELECT DesignationID, DesignationName FROM hrtdesignation ORDER BY DesignationName";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) 
					{ 
				?>
				<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['cboDesignation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>
		<tr class="HiRow">
			<td><input type="checkbox" name="chkStatus" value="1" checked="checked" /></td>
			<td colspan="2"><b>Search current officers only</b></td>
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
?>
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:80px">Gradation</td>
		<td style="width:230px">Full Name</td>
		<td style="width:230px">Designation/ Current Status</td>
		<td style="width:230px">Office Name</td>
	</tr>
	<?php
		// setting flag if current officers are selected
		$onlyCurrent=1;

			if($_POST['chkStatus']==1);
			exit();
		//}
		
		if($_POST['rdoChoice']==1) //search by part name
		{
			$sqlVacantSince = "SELECT 
									hrpersonnel.EmpID,
									hrpersonnel.GradationNo,
									hrpersonnel.FullName,
									hrtdesignation.DesignationName,
									hrtpost.PostName,
									hrtoffice.OfficeName,
									hrofficial.JobStatusID
							
								FROM hrpersonnel
								INNER JOIN hrofficial ON hrofficial.EmpID=hrpersonnel.EmpID
								LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
								LEFT JOIN hrtpost ON hrtpost.EmpID=hrpersonnel.EmpID
								LEFT JOIN hrtoffice ON hrtoffice.OfficeID=hrtpost.OfficeID
								WHERE hrpersonnel.FullName LIKE '%".$_POST['txtPartName']."%'
								ORDER BY FullName ASC";
		}
		
		if($_POST['rdoChoice']==2) //search by office/district
		{
			$sqlVacantSince = 	"SELECT 
									hrpersonnel.EmpID,
									hrpersonnel.GradationNo,
									hrpersonnel.FullName,
									hrtdesignation.DesignationName,
									hrtpost.PostName,
									hrtoffice.OfficeName,
									hrofficial.JobStatusID
							
								FROM hrpersonnel
								INNER JOIN hrofficial ON hrofficial.EmpID=hrpersonnel.EmpID
								LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
								LEFT JOIN hrtpost ON hrtpost.EmpID=hrpersonnel.EmpID
								LEFT JOIN hrtoffice ON hrtoffice.OfficeID=hrtpost.OfficeID
								WHERE hrtoffice.OfficeName LIKE '%".$_POST['txtOffice']."%'
								ORDER BY FullName ASC";
		}
		
		
		if($_POST['rdoChoice']==3) //search by designation
		{
			$sqlVacantSince = 	"SELECT 
									hrpersonnel.EmpID,
									hrpersonnel.GradationNo,
									hrpersonnel.FullName,
									hrtdesignation.DesignationName,
									hrtpost.PostName,
									hrtoffice.OfficeName,
									hrofficial.JobStatusID
							
								FROM hrpersonnel
								INNER JOIN hrofficial ON hrofficial.EmpID=hrpersonnel.EmpID
								LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
								LEFT JOIN hrtpost ON hrtpost.EmpID=hrpersonnel.EmpID
								LEFT JOIN hrtoffice ON hrtoffice.OfficeID=hrtpost.OfficeID
								WHERE hrofficial.CurrentDesignationID = ".$_POST['cboDesignation']."
								ORDER BY FullName ASC";
		}
	
		$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
		
		while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
	 ?>
	 	<tr>
			<td valign="top"><?php echo $rsVacantSince['GradationNo']; ?></td>
			<td valign="top"><?php echo "<a href='rptOfficersProfile.php?i=".$rsVacantSince['EmpID']."'>".$rsVacantSince['FullName']."</a>"; ?></td>
			<td valign="top">
			<?php
			if($rsVacantSince['JobStatusID']>=2 and $rsVacantSince['JobStatusID']<=4)
			  	echo "Not in service";
			else
			{
				if($rsVacantSince['PostName']==NULL)
					echo $rsVacantSince['DesignationName'];
				else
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
