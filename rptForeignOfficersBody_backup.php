<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Officers in foreign countries</td></tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:80px"><!--<a href="rptForeignOfficers.php?s=GradationNo">Grad. No.</a>-->Gradation</td>
		<td style="width:150px"><!--<a href="rptForeignOfficers.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:150px"><!--<a href="rptForeignOfficers.php?s=LPosition">Designation</a>-->Designation</td>
		<td style="width:150px"><!--<a href="rptForeignOfficers.php?s=LOrganization">Organization</a>-->Organization</td>
		<td style="width:100px"><!--<a href="rptForeignOfficers.php?s=CountryName">Country</a>-->Country</td>		
		<td style="width:100px" align="right"><!--<a href="rptForeignOfficers.php?s=FromDate">Joining Date</a>-->Joining Date</td>
	</tr>
<?php
	//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = 	"SELECT
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrposting.LPosition,
							hrposting.LOrganization,
							hrtcountry.CountryName,
							hrposting.FromDate
						FROM
							hrpersonnel
						Inner Join 
							hrposting ON hrposting.EmpID = hrpersonnel.EmpID
						Inner Join 
							hrtcountry ON hrtcountry.CountryID=hrposting.CountryID
						WHERE (hrposting.ToDate = '000-00-00'  OR hrposting.ToDate >= CURDATE())
						AND hrposting.CountryID !=1 ORDER BY ".$sortedby." ASC";
						//Only in Lien officers can be posted in foreign countries

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['LPosition']; ?></td>
		<td><?php echo $rsVacantSince['LOrganization']; ?></td>
		<td><?php echo $rsVacantSince['CountryName']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
	</tr>
<?php } ?>
</table>
</div>