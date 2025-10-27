<?php
	include_once("common/connection.php");

	$q	= $_GET["q"];
	$sql= "SELECT PostID, PostName FROM hrtpost WHERE OfficeID = '".$q."'  AND hrtpost.IsActive=1 ORDER BY PostName";
	$result = mysqli_query($conn, $sql);
	
	echo "<input type='hidden' name='cboZone' value=".$q.">";

	echo "<select name='cboPost' style='width:220px'>";

	while($row = mysqli_fetch_array($result)) {
		echo "<option value=" . $row['PostID'] . ">" . $row['PostName'] . "</option>";
	}
	echo "</select>";
	echo "<br><br> <b>List of Vacant Posts</b> ";
	
	$sqlVacantSince = "SELECT
								hrtpost.PostID,
								hrtpost.PostName,
								hrtpost.VacantDate,
								hrtdesignation.DesignationName,
								hrtoffice.OfficeName
							FROM
								hrtpost
								Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
								Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							WHERE
								hrtpost.EmpID=0 AND hrtpost.IsActive=1
								AND hrtoffice.OfficeID=".$q." Order by PostName ASC";
	$QueryVacantSince=mysqli_query($conn, $sqlVacantSince) or die(mysqli_error($conn));
?>
<table>
<?php while($row=mysqli_fetch_array($QueryVacantSince)) {?>
<tr><td><?php echo $row['PostID']."  ".$row['PostName'];?></td></tr>
<?php } ?>
</table>

<br />
<b>List of Officers In This Office</b><br />
<?php 
$query1="SELECT
	db_hr.hrpersonnel.FullName,
	db_hr.hrtdesignation.OrderID,
	db_hr.hrtpost.PostName
	FROM db_hr.hrpersonnel   
	INNER JOIN db_hr.hrofficial ON db_hr.hrpersonnel.EmpID=db_hr.hrofficial.EmpID  
	LEFT JOIN db_hr.hrtdesignation ON db_hr.hrtdesignation.DesignationID=db_hr.hrofficial.CurrentDesignationID 
	LEFT JOIN db_hr.hrtpost ON db_hr.hrtpost.EmpID = db_hr.hrpersonnel.EmpID
	LEFT JOIN db_hr.hrtoffice ON db_hr.hrtoffice.OfficeID = db_hr.hrtpost.OfficeID
	LEFT JOIN db_hr.hrjobstatus ON db_hr.hrjobstatus.ID = db_hr.hrofficial.JobStatusID
	WHERE db_hr.hrtoffice.OfficeID=".$q." Order by OrderID ASC";
$result1=mysqli_query($conn, $query1) or die(mysqli_error($conn));
$count=0;
while($row1=mysqli_fetch_array($result1)) {
$count=$count+1;	
echo $count.'.&nbsp;<span style="color:red;">'.$row1['FullName']."</span>";?><br /><?php echo $row1['PostName'];?><br /><br />	
<?php } ?>
