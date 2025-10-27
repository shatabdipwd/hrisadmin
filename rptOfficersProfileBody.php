<?php
		$sqlVacantSince = 	"SELECT 
						hrpersonnel.GradationNo,
						hrpersonnel.FullName,
						hrpersonnel.ImagePath,
						hrtdesignation.DesignationName,
						hrpersonnel.PhoneRes AS PPhone,
						hrpersonnel.PhoneMobile,
						hrpersonnel.Email,
						hrtpost.PostName,
						hrtoffice.OfficeName,
						hrtpost.Phone,
						hrtpost.PhoneRes,
						hrtpost.Fax,
						hrtpost.PEmail
												
					FROM hrpersonnel
					INNER JOIN hrofficial ON hrofficial.EmpID=hrpersonnel.EmpID
					LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
					LEFT JOIN hrtpost ON hrtpost.EmpID=hrpersonnel.EmpID
					LEFT JOIN hrtoffice ON hrtoffice.OfficeID=hrtpost.OfficeID
					WHERE hrpersonnel.EmpID=".$_REQUEST['i'];

		$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
		$rsVacantSince = mysqli_fetch_array($resultVacantSince);
?>

<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>&nbsp;</td></tr>
</table>

<!-- search criteria -->
<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:600px; border-collapse:collapse" bordercolor="#CC0000">
<tr height="18" class="MenuCap"><td>Personal Info.</td></tr>
<tr><td>
<table cellpadding="2" cellspacing="4" border="0" width="100%">
	<tr class="HiRow">
		<td style="width:5px">&nbsp;</td>
		<td style="width:100px"><b>Gradation No.:</b></td>
		<td style="width:280px"><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td rowspan="6" align="right">
		<?php 
			if($rsVacantSince['ImagePath']=="") 
				{
					echo "&nbsp;"; 
				}
			else 
				{
					echo "<img src='images/PP/".$rsVacantSince['ImagePath']."' border='1px' />"; 
				}
		?></td>
	</tr>	
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Name:</b></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
	</tr>
			
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Designation:</b></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Phone:</b></td>
		<td><?php echo $rsVacantSince['PPhone']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Mobile:</b></td>
		<td><?php echo $rsVacantSince['PhoneMobile']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Email:</b></td>
		<td><?php echo $rsVacantSince['hrpersonnel.Email']; ?></td>
	</tr>		
</table>
	
</td></tr>	

<tr height="18" class="MenuCap"><td>Office Info.</td></tr>

<tr><td>	
<table cellpadding="2" cellspacing="4" border="0" width="100%">
	<tr class="HiRow">
		<td style="width:5px">&nbsp;</td>
		<td style="width:100px"><b>Post:</b></td>
		<td style="width:350px"><?php echo $rsVacantSince['PostName']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Office Name:</b></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Phone (Off.):</b></td>
		<td><?php echo $rsVacantSince['Phone']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Phone (Res.):</b></td>
		<td><?php echo $rsVacantSince['PhoneRes']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Fax:</b></td>
		<td><?php echo $rsVacantSince['Fax']; ?></td>
	</tr>
	
	<tr class="HiRow">
		<td>&nbsp;</td>
		<td><b>Email (Off.):</b></td>
		<td><?php echo $rsVacantSince['PEmail']; ?></td>
	</tr>	
</table>
</td></tr>

<!-- tr height="18"><td align="center"><a href="rptFindOfficers.php" class="MenuLink"><b>Search again</b></td></tr -->

</table>
<!-- end of search criteria -->