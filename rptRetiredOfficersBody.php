<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr>
    <td><div class="page_title">Officers In Deputation</div>
	 <div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="rptRetiredOfficers.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="rptRetiredOfficers.php?ce=1">Civil</a></div></td>
    </tr>
</table>

<div class="mainblock">
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
    <td style="width:50px" align="right">SL</td>
		<td style="width:50px"><!-- <a href="rptDeputedOfficers.php?s=GradationNo">Gradation No.</a> -->Gradation</td>
		<td style="width:200px"><!--<a href="rptDeputedOfficers.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:160px"><!--<a href="rptDeputedOfficers.php?s=PostName">Designation</a>-->Designation</td>
		<td style="width:320px"><!--<a href="rptDeputedOfficers.php?s=OfficeName">Office Name</a>-->Office Name</td>
		<!--<td style="width:50px" align="right"><!--<a href="rptDeputedOfficers.php?s=FromDate">Join Date</a>Join Date</td>-->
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
	
	
	/* 
	$sqlVacantSince = 	"SELECT
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							hrposting.FromDate							
						FROM
							hrpersonnel
						Inner Join 
							hrtpost ON hrpersonnel.EmpID = hrtpost.EmpID
						Inner Join
							hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
						Inner Join 
							hrposting ON hrposting.EmpID = hrpersonnel.EmpID
						WHERE hrposting.ToDate = '000-00-00' AND  hrtpost.OfficeID IN
						(SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID = 165
						UNION
						SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.CircleID IN 
						(SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID = 165)
						UNION
						SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.CircleID IN
						(SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.CircleID IN
						(select hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID = 165)))
						AND ce='".$ce."' 
						AND hrpersonnel.OrderID!=0
						ORDER BY hrofficial.ClassID ASC, hrpersonnel.OrderID ASC";
						*/
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							hrofficial.JobStatusRemarks,
							db_hr.hrofficial.JobStatusID,
							db_hr.hrjobstatus.JobStatus
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN db_hr.hrjobstatus ON db_hr.hrjobstatus.ID = db_hr.hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID=2
						AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
						AND ce='".$ce."'
						AND hrpersonnel.OrderID!=0 
						ORDER BY hrpersonnel.OrderID ASC";
						//Deputation Job Status = 5

	//$resultVacantSince	= mysqli_query($conn, "CALL spLstDepu($ce)");
	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$sl=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) { $sl=$sl+1;
 ?>
	<tr>
    	<td><?php echo $sl;?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php /*echo $rsVacantSince['PostName']; */  echo $rsVacantSince['DesignationName'];?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<!--<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td> -->
	</tr>
<?php } ?>
</table>
</div>
