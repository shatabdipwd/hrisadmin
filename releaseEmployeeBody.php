<table align="center" style="width:800px;">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:805px;">
		<tr class="pageHeading"><td>Release Request From Other Office:</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->
<tr><td>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
        <td style="width:150px">Office Name</td>
		<td style="width:170px"></td>
	</tr>
<?php

		$officeid=$_SESSION['OfficeID'];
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
			{
				$officeid.=",".$row_division['OfficeID'];
			}
			$where.=' AND hrreleaserequest.OfficeID IN ('.$officeid.')';
			
			
	$sqlVacantSince = "SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.EmpID,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName,
							hrtoffice.OfficeID,
							hrtpost.PostID,
							hrposting.PostingID,
							hrofficial.JobStatusRemarks,
							db_hr.hrofficial.JobStatusID,
							db_hr.hrjobstatus.JobStatus
						FROM
							hrreleaserequest
							INNER JOIN hrpersonnel ON hrpersonnel.EmpID=hrreleaserequest.EmpID
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrposting ON hrposting.PostID = hrtpost.postID
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN db_hr.hrjobstatus ON db_hr.hrjobstatus.ID = db_hr.hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
						AND (hrofficial.ClassID=4 OR hrofficial.ClassID=5)
						AND hrpersonnel.OrderID!=0
						".$where."
						ORDER BY hrtoffice.OfficeID ASC, hrtdesignation.OrderID ASC;"; 

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$i=0;
	$previousofficename='';
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
		?>
 
	<tr>
		<td><?php echo $i; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
        <td><?php echo $rsVacantSince['OfficeName']; ?></td>
          <td>    <?php
	$query="select * from hrreleaserequest where IsReleased=0 AND EmpID='".$rsVacantSince['EmpID']."'";
	$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
	if(mysqli_num_rows($result)>=1)
	{
	echo "<b>Released<b>";
	}
	else { ?>
		<a href="releaseEmployeeAction1.php?EmpID=<?php echo $rsVacantSince['EmpID']; ?>&PostID=<?php echo $rsVacantSince['PostID']; ?>&PostingID=<?php echo $rsVacantSince['PostingID']; ?>&OfficeID=<?php echo $rsVacantSince['OfficeID']; ?>" onclick="JavaScript:return(confirm('Are you sure to release this employee?'));">Release Now</a>
        <?php } ?>
        </td>
    </tr>
<?php 	 } 
?>
</table>
</div>

	
	</td>
</tr>
</table>
</body>
</html>