<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr>
    <td><div class="page_title">Officers In Reserve List</div>
	 <div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="rptReserveOfficers.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="rptReserveOfficers.php?ce=1">Civil</a></div></td>
    </tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
    <td style="width:25px">SL</td>
		<td style="width:100px"><!--<a href="rptReserveOfficers.php?s=GradationNo">Gradation No.</a>-->Gradation No.</td>
		<td style="width:200px"><!--<a href="rptReserveOfficers.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:160px"><!--<a href="rptReserveOfficers.php?s=PostName">Designation</a>-->Designation</td>
		<td style="width:220px"><!--<a href="rptReserveOfficers.php?s=Deputation">Remarks</a>-->Office Name</td>
		<td style="width:80px" align="right"><!--<a href="rptReserveOfficers.php?s=FromDate">Date of Joining</a>-->Joining date</td>
	</tr>
<?php
	if(isset($_GET['ce']))
	{
	$ce=$_GET['ce'];	
	}
	else
	{
		$ce=1;
	}
	
    
	//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	$sqlVacantSince = "Select hrpersonnel.EmpID,
hrpersonnel.GradationNo,
hrpersonnel.FullName,
hrpersonnel.OrderID,
hrtoffice.OfficeName,
hrtdesignation.DesignationName,
hrposting.FromDate
FROM hrpersonnel
Inner Join hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
Inner Join hrtdesignation on hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
Inner Join hrtpost ON hrpersonnel.EmpID = hrtpost.EmpID
LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
Inner Join hrposting ON hrposting.EmpID = hrpersonnel.EmpID							
WHERE 
hrposting.ToDate = 0000-00-00 AND hrofficial.JobStatusID=8 AND hrpersonnel.ce= '".$ce."'
order by hrpersonnel.OrderID ASC";
						//OfficeID of Reserve = 172

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince) or die(mysqli_error($conn));
	//$resultVacantSince	= mysqli_query($conn, "CALL spLstReserve($ce)", $connHR);
	$sl=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) { $sl=$sl+1;
 ?>
	<tr>
    <td><?php echo $sl; ?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
	</tr>
<?php } ?>
</table>
</div>
