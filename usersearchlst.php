<?php
	session_start();
	session_cache_expire (30);

	include_once("common/connection.php");
	$q = $_GET["q"];

	$sql =	"SELECT
			hrpersonnel.EmpID,
			hrpersonnel.GradationNo,
			hrpersonnel.FullName,
			hrofficial.BCSBatch,
			hrtdesignation.DesignationName
		FROM
			hrpersonnel
			Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
			Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrofficial.CurrentDesignationID
		WHERE ";
		if($_SESSION['sessUserType']==2) {
			$sql .= " hrofficial.ClassID = '2' AND "; // Class 1 Officers
		} elseif($_SESSION['sessUserType']==3) {
			$sql .= " hrofficial.ClassID = '3' AND "; // Class 2 Officers
		}
		$sql .= "hrpersonnel.FullName LIKE '%".$q."%'
		ORDER BY
			hrpersonnel.FullName ASC";
	$result = mysqli_query($conn, $sql);

	echo "<table width='100%' border='1' bordercolor='#CC0000' style='border-collapse: collapse'>";
	echo "<tr class='SrcTableCap' bgcolor='#CC0000'><td width='20%'>Gradation No.</td><td width='40%'><b>Full Name</b></td><td width='40%'><b>Designation</b></td></tr>";

	while($row = mysqli_fetch_array($result)) {
		echo "<tr class='SrcTable'><td>".$row['GradationNo']."</td><td>".$row['FullName']."</td><td>".$row['DesignationName']."</td></tr>";
	}
	echo "</table>";
	mysqli_close($conn);
?>
