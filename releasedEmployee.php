<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management :: Reports</title>
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
    <link rel="stylesheet" type="text/css" href="common/custom.css" />
</head>


<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px" >
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px; background-color:rgba(31, 34, 30, 0.09);"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr>
    <td>
    <div class="page_title">Released Employee List</div>
	 <!--<div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="rptFirstClassOfficer.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="rptFirstClassOfficer.php?ce=1">Civil</a></div> -->
     </td>
	</tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<!--<td style="width:40px">Grad No.</td>-->
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
		<td style="width:170px">Released From</td>
        <!--<td style="width:170px">Email</td>-->
	</tr>
<?php
	$sqlVacantSince = "SELECT
							hrrelease.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrpersonnel.OffEmail,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName,
							hrofficial.JobStatusRemarks,
							db_hr.hrofficial.JobStatusID,
							db_hr.hrjobstatus.JobStatus
						FROM
							hrrelease
							INNER JOIN hrpersonnel ON hrpersonnel.EmpID=hrrelease.EmpID 
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrrelease.OfficeID
							LEFT JOIN db_hr.hrjobstatus ON db_hr.hrjobstatus.ID = db_hr.hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
						AND (hrofficial.ClassID=4 OR hrofficial.ClassID=5)
						AND hrpersonnel.OrderID!=0
						AND hrrelease.IsReleased=1
						ORDER BY hrpersonnel.FullName ASC;"; 

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$i=0;
	$previousofficename='';
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
		?>
 
	<tr>
		<td><?php echo $i; ?></td>
		<!--<td><?php echo $rsVacantSince['GradationNo']; ?></td>-->
		<td><a href="setsession.php?rptid=<?php echo $rsVacantSince['EmpID']; ?>"><?php echo $rsVacantSince['FullName']; ?></a></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
	    <!--<td><?php echo $rsVacantSince['OffEmail']; ?></td>-->
    </tr>
<?php 	$previousofficename=$rsVacantSince['OfficeName'];  } 
		/* echo "<tr><td colspan='5' align='center'><b>Total ".$i." officers listed</b></td></tr>"; */
?>
</table>
</div>

	
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>