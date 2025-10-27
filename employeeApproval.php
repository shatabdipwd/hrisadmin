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
    <div class="page_title">Employee List</div>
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
        <td style="width:200px">Office Name</td>
		<td style="width:100px">Status</td>
        <!--<td style="width:170px">Email</td>-->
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
			
			
			
	$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.EmpID,
							hrpersonnel.ce,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hruserrequest.OfficeID,
							hrtoffice.OfficeName						
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID
							INNER JOIN hruserrequest ON hruserrequest.EmpID=hrpersonnel.EmpID
							INNER JOIN hrtoffice ON hrtoffice.OfficeID=hruserrequest.OfficeID  
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
						AND (hrofficial.ClassID=4 OR hrofficial.ClassID=5)
						AND hrpersonnel.OrderID!=0
						AND hrpersonnel.ce=0
						AND hruserrequest.OfficeID IN (".$officeid.")"; 

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		<!--<td><?php echo $rsVacantSince['GradationNo']; ?></td>-->
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
        <td><?php echo $rsVacantSince['OfficeName']; ?></td>
	    <td><?php if($rsVacantSince['ce']==0) echo "Pending"; else "Approved"; ?></td>
    </tr>
<?php 	} 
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