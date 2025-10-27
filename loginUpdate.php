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
    <div class="page_title">PDS Information Update Officers List</div>
     </td>
	</tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
		<!--<td style="width:170px">Posting</td>-->
        <td style="width:170px">Update Date</td>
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
$sqlVacantSince = "Select distinct(hrentrylog.EmpID), hrpersonnel.FullName, hrtdesignation.DesignationName, hrtoffice.OfficeName,  hrentrylog.EntryDate
from hrentrylog
inner join hrpersonnel on hrpersonnel.EmpID=hrentrylog.EmpID
INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID
LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
WHERE EntryDate BETWEEN '2022-10-06' AND '".date("Y-m-d")."'"; 
	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<!-- <td><?php echo $rsVacantSince['OfficeName'];?></td>-->
        <td><?php echo date('d-m-Y',strtotime($rsVacantSince['EntryDate'])); ?></td>
    </tr>
<?php 	} 
		
?>
</table>
</div>

	
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>