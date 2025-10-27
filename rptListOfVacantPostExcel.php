<?php
ob_start();
session_start();
session_cache_expire (30);

include_once("common/connection.php");

//Checking login status
if(isset($_SESSION['sessUserName'])) {

	$filename="VacantPosts.xls";
	 
	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=$filename");
	header("Pragma: no-cache");
	header("Expires: 0");
	
	//Creating heading of the Excel file
	print "Post\tOffice\tEquivalent Desig.\tVacant Since\t\n";
	
	//Building database query
	$sql = 	"SELECT
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrtpost.PostName,
							hrtoffice.OfficeName,
							posting.FromDate
						FROM
							hrtpost
							Inner Join hrpersonnel ON hrpersonnel.EmpID=hrtpost.EmpID
							Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
							Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							Inner Join
							(
							SELECT 
								hrposting.EmpID,
								MAX(hrposting.FromDate) AS FromDate
							FROM hrposting
							GROUP BY hrposting.EmpID
							) AS posting ON posting.EmpID=hrtpost.EmpID
						WHERE
							hrtpost.EmpID!=0";

	//Opening result set
	$rset	= mysqli_query($conn, $sql);

	//Populating rows
	while ($rs = mysqli_fetch_array($rset)) {
		print 	$rs['GradationNo']."\t".
				$rs['FullName']."\t".
				$rs['PostName']."\t".
				$rs['OfficeName']."\t".
				$rs['FromDate']."\t\n";
	}//while

} //if log in check
else
	header('Location: index.php');
?>

