<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: List of Officers Having No Posting</td></tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr>
		<td style="width:50px">Gradation</td>
		<td style="width:175px">Full Name</td>
		<td style="width:175px">Designation</td>
		<td style="width:250px">Last Posting</td>
		<td style="width:70px" align="right">From</td>
		<td style="width:70px" align="right">To</td>
	</tr>
<?php		
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,	
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							a.FromDate,	
							a.ToDate
						FROM hrpersonnel 
						INNER JOIN hrofficial 
							ON hrofficial.EmpID=hrpersonnel.EmpID
						LEFT JOIN hrtdesignation 
							ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
						LEFT JOIN 
						(SELECT hrposting.PostID, hrposting.EmpID, hrposting.FromDate, hrposting.ToDate FROM hrposting 
						GROUP BY hrposting.EmpID HAVING hrposting.FromDate=MAX(hrposting.FromDate)) a 
							ON a.EmpID=hrpersonnel.EmpID
						LEFT JOIN hrtpost 
							ON hrtpost.PostID=a.PostID
						LEFT JOIN hrtoffice 
							ON hrtoffice.OfficeID=hrtpost.OfficeID
						WHERE hrofficial.JobStatusID=1
						AND hrpersonnel.EmpID NOT IN (select EmpID from hrtpost where EmpID<>0)";

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
		$i++;
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['PostName']." - ".$rsVacantSince['OfficeName']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
		<td align="right"><?php echo $rsVacantSince['ToDate']; ?></td>
	</tr>
<?php 	} 
		echo "<tr><td colspan='7' align='center'><b>Total ".$i." officers found</b></td></tr>";
?>
</table>
</div>