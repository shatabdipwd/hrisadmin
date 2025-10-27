<?php
ob_start();
session_start();
session_cache_expire (30);

include_once("common/connection.php");

//Checking login status
if(isset($_SESSION['sessUserName'])) {

	$filename="NoPDS.xls";
	 
	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=$filename");
	header("Pragma: no-cache");
	header("Expires: 0");
	
	//Creating heading of the Excel file
	print "Class\tGradation No.\tFull Name\tDesignation\tHome District\tDOB\t\n";
	
	//Building database query
	$sql = 	"select 
				hrpersonnel.GradationNo,
				hrtempclass.EmpClassName,
				hrpersonnel.FullName,
				hrpersonnel.DOB,
				hrtdistrict.DistrictName,
				hrtdesignation.DesignationName	
			from hrpersonnel
			inner join hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
			inner join hrtempclass on hrtempclass.EmpClassID=hrofficial.ClassID
			left join hrtdesignation on hrtdesignation.DesignationID=hrofficial.CurrentDesignationID
			left join hrtdistrict on hrtdistrict.DistrictID=hrpersonnel.DistrictID
			
			where hrofficial.JobStatusID=1 and
			hrpersonnel.EmpID not in
			(
			select hrpersonnel.EmpID
			from hrpersonnel
			inner join hrofficial on hrofficial.EmpID=hrpersonnel.EmpID
			where hrpersonnel.MotherName !='' 
			)
			and hrpersonnel.EmpID not in
			(
			select hrpersonnel.EmpID
			from hrpersonnel inner join hreducation on hreducation.EmpID=hrpersonnel.EmpID
			)";

	//Opening result set
	$rset	= mysqli_query($conn, $sql);

	//Populating rows
	while ($rs = mysqli_fetch_array($rset)) {
		print 	$rs['EmpClassName']."\t".
				$rs['GradationNo']."\t".
				$rs['FullName']."\t".
				$rs['DesignationName']."\t".
				$rs['DistrictName']."\t".
				$rs['DOB']."\t\n";
	}//while

} //if log in check
else
	header('Location: index.php');
?>

