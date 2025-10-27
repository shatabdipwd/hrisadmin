<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: List of Officers on Leave</td></tr>
</table>

<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:60px"><!--<a href="rptOfficersLeave.php?s=GradationNo">Grad. #</a>-->Gradation</td>
		<td style="width:150px"><!--<a href="rptOfficersLeave.php?s=FullName">Full Name</a>-->Full Name</td>
		<td style="width:150px"><!--<a href="rptOfficersLeave.php?s=DesignationName">Designation</a>-->Designation</td>
		<td style="width:150px"><!--<a href="rptOfficersLeave.php?s=OfficeName">Office Name</a>-->Office Name</td>
		<td style="width:140px"><!--<a href="rptOfficersLeave.php?s=LeaveName">Leave Type</a>-->Leave Type</td>
		<td style="width:70px" align="right"><!--<a href="rptOfficersLeave.php?s=FromDate">From</a>-->From</td>
		<td style="width:70px" align="right"><!--<a href="rptOfficersLeave.php?s=ToDate">To</a>-->To</td>
	</tr>
<?php
	//getting sort field
	if(isset($_GET["s"])) {
		$sortedby = trim($_GET["s"]);
	} else {
		$sortedby = "GradationNo";
	}
			
	$sqlVacantSince = 	"SELECT
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtleavetype.LeaveName,
							hrleavehistory.FromDate,
							hrleavehistory.ToDate,
							hrleavehistory.Remarks,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName
						FROM
							hrpersonnel
							Inner Join hrleavehistory ON hrleavehistory.EmpID = hrpersonnel.EmpID
							Inner Join hrtleavetype ON hrtleavetype.LeaveTypeID = hrleavehistory.LeaveTypeID
							Left Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
							Left Join hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							Left Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
							Left Join hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
						WHERE
							hrleavehistory.ToDate>=CURDATE()
						ORDER BY ".$sortedby." ASC";

	$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
	
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
 ?>
	<tr>
		<td><?php echo $rsVacantSince['GradationNo']; ?></td>
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
		<td><?php echo $rsVacantSince['LeaveName']; ?></td>
		<td align="right"><?php echo $rsVacantSince['FromDate']; ?></td>
		<td align="right"><?php echo $rsVacantSince['ToDate']; ?></td>
	</tr>
<?php } ?>
</table>
</div>