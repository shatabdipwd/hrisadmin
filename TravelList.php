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
    <div class="page_title">Officers Foreign Travel Information</div>
     <div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="TravelList.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="TravelList.php?ce=1">Civil</a></div>
     </td>
	</tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
		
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
$sqlVacantSince = "SELECT
hrpersonnel.EmpID,
hrpersonnel.FullName,
hrtcountry.CountryName,
hrforeigntravell.FromDate,
hrforeigntravell.ToDate,
hrtdesignation.DesignationName
FROM
hrtcountry
Inner Join hrforeigntravell ON hrforeigntravell.CountryID = hrtcountry.CountryID
inner join hrpersonnel on hrpersonnel.EmpID=hrforeigntravell.EmpID

INNER JOIN hrofficial ON hrforeigntravell.EmpID=hrofficial.EmpID
LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID				
WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
						AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
AND ce='".$ce."' 
AND hrpersonnel.OrderID!=0 
ORDER BY hrpersonnel.OrderID ASC";
 
	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		
		if($rsVacantSince['EmpID']==$preEmpID)
		{
			
		}
		else { $i++; echo "<tr><td>". $i. "</td>"; ?> 

	
		<td><?php echo $rsVacantSince['FullName']; ?> <br /> <?php echo $rsVacantSince['DesignationName']; ?> </td> <td><?php } ?>
		<?php echo $rsVacantSince['CountryName']; ?> (<?php echo date('d-m-Y',strtotime($rsVacantSince['FromDate'])); ?> To <?php echo date('d-m-Y',strtotime($rsVacantSince['ToDate'])); ?> )<br />
<?php 	$preEmpID=$rsVacantSince['EmpID']; } ?>
  </tr>
</table>
</div>

	
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>