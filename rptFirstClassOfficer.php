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
    <div class="page_title">Grade 9 & Above Officers List</div>
	 <div class="button <?php if($_GET['ce']==2) echo 'active';?>"><a href="rptFirstClassOfficer.php?ce=2">E/M</a></div> <div class="button <?php if($_GET['ce']==1 || $_GET['ce']=='') echo 'active';?>"><a href="rptFirstClassOfficer.php?ce=1">Civil</a></div>
     </td>
	</tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<td style="width:40px">Grad No.</td>
        <td style="width:100px">Image</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
		<td style="width:170px">Posting</td>
        <td style="width:70px">Section</td>
        <!--<td style="width:170px">National ID</td>
        <td style="width:170px">Official Phone</td>
        <td style="width:170px">Present Address</td>
        <td style="width:170px">Phone</td>
        <td style="width:170px">Mobile</td>
        <td style="width:170px">Phone</td>
        <td style="width:170px">Mobile</td>
        <td style="width:170px">Email</td>-->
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
							hrpersonnel.GradationNo,
							hrpersonnel.EmpID,
							hrpersonnel.NationalID,
							hrpersonnel.DOB,
							hrpersonnel.PhoneMobile,
							hrpersonnel.FullName,
							hrpersonnel.OffEmail,
							hrpersonnel.ImagePath,
							hrpersonnel.AddressPresent,
							hrpersonnel.PhoneMobile,
							hrtdesignation.DesignationName,
							hrtoffice.Phone,
							hrtoffice.OfficeName,
							hrofficial.JobStatusRemarks,
							hrofficial.JobStatusID,
							hrofficial.TypeID,
							hrjobstatus.JobStatus,
							hrtpost.PostName,
							hrtpost.SectionID
						FROM
							hrpersonnel   
						INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
						WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
						AND (hrofficial.ClassID=2 OR hrofficial.ClassID=6)
						AND ce='".$ce."' 
						AND hrpersonnel.OrderID!=0 
						ORDER BY hrpersonnel.OrderID ASC;"; 
						
						/* AND  hrpersonnel.DistrictID=50 */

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
		<?php if($_SESSION['sessUserType'] == 8) { ?><td><a href="rptPDS.php?rptid=<?php echo $rsVacantSince['EmpID']; ?>" target="_blank"><?php echo $rsVacantSince['FullName']; ?></a></td> <?php } else { ?>
        <td><?php echo $rsVacantSince['FullName']; ?></td> <?php } ?>
		<td><?php echo $rsVacantSince['DesignationName']; if($rsVacantSince['TypeID']==6) echo "(Current Charge)"; ?></td>
		<td><?php if($rsVacantSince['JobStatusID']==6) echo $rsVacantSince['PostName']."<br>"; echo $rsVacantSince['OfficeName']; if($rsVacantSince['JobStatusID']!=1) echo "<br>".$rsVacantSince['JobStatus']; ?></td>
      <td><?php if($rsVacantSince['SectionID']!=0) echo "Section ".$rsVacantSince['SectionID']; ?></td>
       
      <!-- <td><?php echo $rsVacantSince['NationalID']; ?></td>
        <td><?php echo date('d-m-Y',strtotime($rsVacantSince['DOB'])); ?></td>
       <td><?php echo $rsVacantSince['NationalID']; ?></td>
         <td><?php echo $rsVacantSince['PhoneMobile']; ?></td>
	   
        <td><?php echo $rsVacantSince['AddressPresent']; ?></td>
        <td><?php echo $rsVacantSince['Phone']; ?></td>
        <td><?php echo $rsVacantSince['PhoneMobile']; ?></td>
        <td><?php echo $rsVacantSince['Phone']; ?></td>
        <td><?php echo $rsVacantSince['PhoneMobile']; ?></td>
        <td><?php echo $rsVacantSince['OffEmail']; ?></td>-->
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