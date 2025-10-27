<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management :: Reports</title>
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
    <link rel="stylesheet" type="text/css" href="common/custom.css" />
</head>


<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr>
	  <td>
      <div class="page_title">Sub-Assistant Engineers List</div>
	 <div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="rptSecondClassOfficer.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="rptSecondClassOfficer.php?ce=1">Civil</a></div>
     </td>
	</tr>
</table>

<div class="mainblock">
<table align="center" style="width:1010px; border-collapse:collapse;">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<td style="width:60px">Grad No.</td>
        <td style="width:100px">Image</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
		<td style="width:220px">Posting</td>
        <td style="width:70px">Section</td>
        <td style="width:150px">Father's Name</td>
        <td style="width:150px">Date of Birth</td>
        <td style="width:150px">Home District</td>
        <td style="width:150px">Mobile No.</td>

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
		
	$sqlVacantSince = 	"SELECT
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrpersonnel.ImagePath,
							hrpersonnel.FatherName,
							hrpersonnel.DOB,
							hrpersonnel.PhoneMobile,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName,
							hrtpost.SectionID,
							hrtdistrict.DistrictName
						FROM
							hrpersonnel 
							
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
							INNER JOIN hrtdistrict ON hrpersonnel.PerDistrictID = hrtdistrict.DistrictID
						WHERE hrofficial.JobStatusID=1 AND hrofficial.ClassID=3 
						AND ce='".$ce."'
						AND hrpersonnel.OrderID!=0
						ORDER BY hrpersonnel.OrderID ASC;"; 
						
						/*AND hrposting.ToDate='0000-00-00'*/

	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
        <td><?php if($rsVacantSince['ImagePath'] == "" ) { ?>
			<img src="images/PP/PP.gif" width="50px" height="75px" border="1px" title="Photograph" />
			<?php }else { ?>
			<img src="images/PP/<?php echo $rsVacantSince['ImagePath']; ?>" width="50px" border="1px" title="Photograph" />
			<?php } ?></td>
            <!--<td><a href="rptPDS.php?rptid=<?php echo $rsVacantSince['EmpID']; ?>" target="_blank"><?php echo $rsVacantSince['FullName']; ?></a></td>-->
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
        <td><?php if($rsVacantSince['SectionID']!=0) echo "Section ".$rsVacantSince['SectionID']; ?></td>
        <td><?php echo $rsVacantSince['FatherName']; ?></td>
        <td><?php echo date('d-m-Y',strtotime($rsVacantSince['DOB'])); ?></td>
        <td><?php echo $rsVacantSince['DistrictName']; ?></td>
        <td><?php echo $rsVacantSince['PhoneMobile']; ?></td>
	</tr>
<?php 	} 
		echo "<tr><td colspan='5' align='center'><b>Total ".$i." officers listed</b></td></tr>";
?>
</table>
</div>
	
	</td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>