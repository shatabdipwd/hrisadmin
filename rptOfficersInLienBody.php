<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr>
    <td><div class="page_title">Officers In Lien</div>
	 <div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="rptOfficersInLien.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="rptOfficersInLien.php?ce=1">Civil</a></div></td>
    </tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">

<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
    <td style="width:50px">SL</td>
		<td style="width:50px"><!-- <a href="rptDeputedOfficers.php?s=GradationNo">Gradation No.</a> -->Gradation</td>
		<td style="width:250px"><!--<a href="rptDeputedOfficers.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:210px"><!--<a href="rptDeputedOfficers.php?s=PostName">Designation</a>-->Designation</td>
		<td style="width:220px"><!--<a href="rptDeputedOfficers.php?s=OfficeName">Office Name</a>-->Office Name</td>
		<!--<td style="width:50px" align="right"><!--<a href="rptDeputedOfficers.php?s=FromDate">Join Date</a>Join Date</td>-->
	</tr>
	<!--<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:50px"><!--<a href="rptOfficersInLien.php?s=GradationNo">Grad. #</a>Gradation</td>
		<td style="width:135px"><!--<a href="rptOfficersInLien.php?s=FullName">Full Name</a>Full Name</td>
		<td style="width:135px"><!--<a href="rptOfficersInLien.php?s=DesignationName">Designation</a>esignation</td>
		<td style="width:135px"><!--<a href="rptOfficersInLien.php?s=LPosition">Lien Position</a>--Lien Position</td>
		<td style="width:135px"><!--<a href="rptOfficersInLien.php?s=LOrganization">Organization</a>--Organization</td>
		<td style="width:135px"><!--<a href="rptOfficersInLien.php?s=LAddress">Address</a>--Address</td>
		<td style="width:70px" align="right"><!--<a href="rptOfficersInLien.php?s=FromDate">From</a>--From</td> -->
	
<?php
	//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
	
	if(isset($_GET['ce']))
	{
	$ce=$_GET['ce'];	
	}
	else
	{
		$ce=1;
	}
	
	/*$sqlVacantSince = 	"SELECT
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrposting.LPosition,
							hrposting.LOrganization,
							hrposting.LAddress,
							hrposting.LRemarks,
							hrposting.FromDate						
						FROM
							hrpersonnel
						Inner Join 
							hrposting ON hrpersonnel.EmpID = hrposting.EmpID
						Inner Join 
							hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
						Left Join 
							hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
						WHERE
							hrofficial.JobStatusID = 1 AND
							hrposting.InLien = 1 AND
							hrposting.PostingID
							IN(SELECT MAX(PostingID) FROM hrposting GROUP BY EmpID) 
						ORDER BY ".$sortedby." ASC"; */
						
						$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							hrofficial.JobStatusRemarks,
							hrofficial.JobStatusID,
							hrjobstatus.JobStatus
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID=5
						AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
						AND ce='".$ce."'
						AND hrpersonnel.OrderID!=0 
						ORDER BY hrpersonnel.OrderID ASC";

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$sl=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) { $sl=$sl+1;
 ?>
    <tr>
    	<td><?php echo $sl;?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName'];?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
        
		<!--<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['LPosition']; ?></td>
		<td><?php echo $rsVacantSince['LOrganization']; ?></td>
		<td><?php echo $rsVacantSince['LAddress']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>-->
	</tr>
<?php } ?>
</table>
</div>