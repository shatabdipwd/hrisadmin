<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Officers in foreign countries</td></tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:50px"><!--<a href="rptForeignOfficers.php?s=GradationNo">Grad. No.</a>-->Gradation</td>
		<td style="width:180px"><!--<a href="rptForeignOfficers.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:150px"><!--<a href="rptForeignOfficers.php?s=LPosition">Designation</a>-->Designation</td>
		<td style="width:120px"><!--<a href="rptForeignOfficers.php?s=LOrganization">Organization</a>-->Country</td>
        <td style="width:150px"><!--<a href="rptForeignOfficers.php?s=LOrganization">Organization</a>-->Purpose</td>
		<td style="width:80px"><!--<a href="rptForeignOfficers.php?s=CountryName">Country</a>-->From Date</td>		
		<td style="width:80px" align="right"><!--<a href="rptForeignOfficers.php?s=FromDate">Joining Date</a>-->To Date</td>
	</tr>
<?php
	//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = 	"SELECT
							ForeignTravellID,
							hrtcountry.CountryName,
							hrforeigntravell.Purpose,
							hrforeigntravell.FromDate,
							hrforeigntravell.ToDate,
							hrpersonnel.GradationNo,
							hrpersonnel.EmpID,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrjobstatus.JobStatus
						FROM
							hrtcountry
							Inner Join hrforeigntravell ON hrforeigntravell.CountryID = hrtcountry.CountryID
							Inner Join hrpersonnel ON hrpersonnel.EmpID=hrforeigntravell.EmpID
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
							LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
						AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
						AND hrpersonnel.OrderID!=0 
						AND(hrforeigntravell.ToDate = '000-00-00'  OR hrforeigntravell.ToDate >= CURDATE())
						AND hrforeigntravell.ToDate != '000-00-00'
						ORDER BY ForeignTravellID ASC";
						//Only in Lien officers can be posted in foreign countries

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['CountryName']; ?></td>
        <td><?php echo $rsVacantSince['Purpose']; ?></td>
        <td align="right"><?php echo date('d-m-Y',strtotime($rsVacantSince['FromDate'])); ?></td>
		<td align="right"><?php echo date('d-m-Y',strtotime($rsVacantSince['ToDate'])); ?></td>
	</tr>
<?php } ?>
</table>
</div>