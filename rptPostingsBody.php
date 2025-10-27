<?php
//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = 	"SELECT
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							posting.FromDate,
							hrofficial.JobStatusID,
							hrjobstatus.JobStatus
						FROM
							hrtpost
							Inner Join hrpersonnel ON hrpersonnel.EmpID=hrtpost.EmpID
							Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
							Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID  
							LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
							LEFT JOIN
							(
							SELECT 
								hrposting.EmpID,
								MAX(hrposting.FromDate) AS FromDate
							FROM hrposting
							GROUP BY hrposting.EmpID
							) AS posting ON posting.EmpID=hrtpost.EmpID
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15 AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
							AND hrtpost.EmpID!=0
							AND hrpersonnel.OrderID!=0
							AND ce=1
							ORDER BY hrpersonnel.OrderID ASC";
						//ORDER BY LEFT(hrpersonnel.GradationNo, 1) ASC, CONVERT(SUBSTRING(hrpersonnel.GradationNo, 4), SIGNED INTEGER) ASC
?>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: Current Postings of Officers</td></tr>
	<tr align="right"><td><a href="rptPostingsExcel.php" style="text-decoration:none; color:#CC0000; font-weight:bold">Export to Excel</a></td></tr>
</table>

<div class="mainblock">
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
    <td style="width:30px">SL</td>
		<td style="width:50px"><!--<a href="rptPostings.php?s=GradationNo">Gradation No.</a>-->Gradation</td>
		<td style="width:200px"><!--<a href="rptPostings.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:160px"><!--<a href="rptPostings.php?s=PostName">Designation</a>-->Designation</td>
		<td style="width:290px"><!--<a href="rptPostings.php?s=OfficeName">Office Name</a>-->Office Name</td>
		<td style="width:80px" align="right"><!--<a href="rptPostings.php?s=FromDate">From Date</a>-->Join Date</td>
	</tr>
<?php
	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
		$i++;
 	?>
		<tr>
        <td><?php echo $i; ?></td>
			<td><?php echo $rsVacantSince['GradationNo']; ?></td>
			<td><?php echo $rsVacantSince['FullName']; ?></td>
			<td><?php echo $rsVacantSince['PostName']; ?></td>
			<td><?php echo $rsVacantSince['OfficeName']; ?></td>
			<td align="right"><?php echo date('d-m-Y',strtotime($rsVacantSince['FromDate'])); ?></td>
		</tr>
	<?php } ?>
		<tr>
			<td colspan="5" align="center"><b>Total <?php echo $i;?> postings listed</b></td>
		</tr>
</table>
</div>