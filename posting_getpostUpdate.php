<?php
	include_once("common/connection.php");
	session_start();

	$q = $_GET["q"];
	$s = $_GET["selectedid"];
	
	if($_SESSION['sessUserType']==5) {
	$sql= "SELECT PostID, PostName, hrtpost.EmpID as isvacant, hrtdesignation.OrderID,hrpersonnel.FullName 
	FROM hrtpost 
	Inner join hrtdesignation on hrtdesignation.DesignationID=hrtpost.DesignationID
	LEFT JOIN hrpersonnel ON hrpersonnel.EmpID = hrtpost.EmpID
	WHERE OfficeID = '".$q."'   
	AND hrtpost.IsActive=1
	AND hrtpost.empID=0
	AND hrtdesignation.DesignationID NOT IN (1,2,3,4,5,6,7,8)
	OR hrtpost.PostID= '".$s."'
	ORDER BY hrtdesignation.OrderID ASC";
	$result = mysqli_query($conn, $sql);
	echo "<select name='cboPost' style='width:220px'>";
	while($row = mysqli_fetch_array($result)) {
		if($row['PostID'] == $s) {
			echo "<option value=" . $row['PostID']." selected>" . $row['PostName'] . "</option>";
		} else {
			echo "<option value=" . $row['PostID'].">" . $row['PostName'] . "</option>";
		}
	}
	echo "</select>"; } else {
	$sql= "SELECT PostID, PostName, hrtpost.EmpID as isvacant, hrtdesignation.OrderID,hrpersonnel.FullName 
	FROM hrtpost 
	Inner join hrtdesignation on hrtdesignation.DesignationID=hrtpost.DesignationID
	LEFT JOIN hrpersonnel ON hrpersonnel.EmpID = hrtpost.EmpID
	WHERE OfficeID = '".$q."'  
	AND hrtpost.IsActive=1
	ORDER BY hrtdesignation.OrderID ASC";
	$result = mysqli_query($conn, $sql);

	echo "<select name='cboPost' style='width:220px'>";

	while($row = mysqli_fetch_array($result)) {
		if($row['PostID'] == $s) {
			echo "<option value=" . $row['PostID']." selected>" . $row['PostName'] . "</option>";
		} else {
			echo "<option value=" . $row['PostID'].">" . $row['PostName'] . "</option>";
		}
	}
	echo "</select>";
	}
	
	
	//$sql= "SELECT PostID, PostName FROM hrtpost WHERE OfficeID = '".$q."' ORDER BY PostName";
	
?>
