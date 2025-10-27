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
      <div class="page_title">Class 3 Employees List</div>
	 
     </td>
	</tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse;">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<td style="width:40px">Grad No.</td>
		<td style="width:150px">Full Name</td>
		<td style="width:150px">Designation</td>
        <td style="width:150px">Status</td>
		<td style="width:170px">Posting</td>
	</tr>
<?php	


		
	/*$sqlVacantSince = 	"SELECT 
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName,
							hrtemptype.EmpTypeName
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
							LEFT JOIN hrtemptype ON hrtemptype.EmpTypeID=hrofficial.TypeID
						WHERE hrofficial.JobStatusID=1 AND hrofficial.ClassID=4
						AND hrpersonnel.OrderID!=0
						ORDER BY hrpersonnel.OrderID ASC;";  */
						
			
	$sqlVacantSince="SELECT 
		hrpersonnel.GradationNo,
		hrpersonnel.OrderID,
		hrpersonnel.FullName,
		hrtdesignation.DesignationID,
		hrtdesignation.DesignationName,
		hrtoffice.OfficeName,
		hrtoffice.OfficeNameBn,
		hrofficial.JobStatusRemarks,
		hrofficial.JobStatusID,
		hrjobstatus.JobStatus_ForPublic,
		hrtemptype.EmpTypeName,
		posting.FromDate
		FROM
		hrpersonnel   
		INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
		LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
		LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
		LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
		LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
		LEFT JOIN hrtemptype ON hrtemptype.EmpTypeID=hrofficial.TypeID
		LEFT JOIN
		(
		SELECT 
			hrposting.EmpID,
			MAX(hrposting.FromDate) AS FromDate
		FROM hrposting
		GROUP BY hrposting.EmpID
		) AS posting ON posting.EmpID=hrtpost.EmpID
		WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
		AND hrofficial.ClassID=4
		AND hrpersonnel.OrderID!=0 
		AND hrpersonnel.ce!=0
		ORDER BY hrpersonnel.OrderID ASC;";

	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
        <td><?php echo $rsVacantSince['EmpTypeName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
	</tr>
<?php 	}  echo $designation;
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