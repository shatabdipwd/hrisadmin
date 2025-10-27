<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: List of All Officers</td></tr>
</table>

<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr bgcolor="#999999" style="font-weight:bold">
		<td style="width:50px">Sl.</td>
		<td style="width:50px">GradNo</td>
		<td style="width:125px">Full Name</td>
		<td style="width:150px">Designation</td>
		<td style="width:125px">Father Name</td>
		<td style="width:50px">OfficeID</td>
		<td style="width:50px">Cader</td>
		<td style="width:50px">Status</td>
	</tr>
<?php		
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrpersonnel.FatherName,
						
							hrofficial.OfficialID,
							hrofficial.CadreName,
							hrofficial.JobStatusID,
							
							hrtdesignation.DesignationName
						
						FROM		hrpersonnel
						LEFT JOIN	hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID
						LEFT JOIN 	hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
						ORDER BY	hrofficial.JobStatusID";

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['FatherName']; ?></td>
		<td><?php echo $rsVacantSince['OfficialID']; ?></td>
		<td><?php echo $rsVacantSince['CadreName']; ?></td>
		<td><?php if($rsVacantSince['JobStatusID']==1) 
						echo 'Current';
				  elseif($rsVacantSince['JobStatusID']==2)
				  		echo 'Retired';
				  else echo 'Other';
			?>
		</td>
	</tr>
<?php 	} 
		echo "<tr><td colspan='7' align='center'><b>Total ".$i." officers listed</b></td></tr>";
?>
</table>
