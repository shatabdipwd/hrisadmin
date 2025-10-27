<?php
//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = 	"select 
							hrpersonnel.GradationNo,
							hrtempclass.EmpClassName,
							hrpersonnel.FullName,
							hrpersonnel.DOB,
							hrtdistrict.DistrictName,
							hrtdesignation.DesignationName	
						from hrpersonnel
						inner join hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
						inner join hrtempclass on hrtempclass.EmpClassID=hrofficial.ClassID
						left join hrtdesignation on hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
						left join hrtdistrict on hrtdistrict.DistrictID=hrpersonnel.DistrictID
						
						where hrpersonnel.OrderID!=0 and hrofficial.JobStatusID=1 and
						hrpersonnel.EmpID not in
						(
						select hrpersonnel.EmpID
						from hrpersonnel
						inner join hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
						where hrpersonnel.MotherName !='' 
						)
						and hrpersonnel.EmpID not in
						(
						select hrpersonnel.EmpID
						from hrpersonnel inner join hreducation on hreducation.EmpID=hrpersonnel.EmpID
						)
						
						ORDER By hrofficial.ClassID ASC, hrpersonnel.OrderID ASC";
?>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Officers - PDS Not Submitted</td></tr>
	<tr align="right"><td><a href="rptNoPDSExcel.php" style="text-decoration:none; color:#CC0000; font-weight:bold">Export to Excel</a></td></tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:60px"><!--<a href="rptNoPDS.php?s=EmpClassName">Class</a>-->Class</td>
		<td style="width:100px"><!--<a href="rptNoPDS.php?s=GradationNo">Gradation No.</a>-->Gradation</td>
		<td style="width:220px"><!--<a href="rptNoPDS.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:200px"><!--<a href="rptNoPDS.php?s=DesignationName">Designation</a>-->Designation</td>
		<td style="width:100px"><!--<a href="rptNoPDS.php?s=DistrictName">Home District</a>-->Home District</td>
		<td style="width:100px" align="right"><!--<a href="rptNoPDS.php?s=DOB">Date of Birth</a>-->Date of Birth</td>
	</tr>
<?php
	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
		$i++;
 	?>
		<tr>
			<td><?php echo $rsVacantSince['EmpClassName']; ?></td>
			<td><?php echo $rsVacantSince['GradationNo']; ?></td>
			<td><?php echo $rsVacantSince['FullName']; ?></td>
			<td><?php echo $rsVacantSince['DesignationName']; ?></td>
			<td><?php echo $rsVacantSince['DistrictName']; ?></td>
			<td align="right"><?php echo $rsVacantSince['DOB']; ?></td>
		</tr>
	<?php } ?>
		<tr>
			<td colspan="5" align="center"><b>Total <?php echo $i;?> postings listed</b></td>
		</tr>
</table>
</div>