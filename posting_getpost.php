<?php
session_start();
	include_once("common/connection.php");
	?>
<style type="text/css">
.option { margin-bottom:10px !important; }
</style>
    
<?php
	$q	= $_GET["q"];
	if($_SESSION['sessUserType']==5) {
	$sql= "SELECT PostID, PostName, hrtpost.EmpID as isvacant, hrtdesignation.OrderID,hrpersonnel.FullName 
	FROM hrtpost 
	Inner join hrtdesignation on hrtdesignation.DesignationID=hrtpost.DesignationID
	LEFT JOIN hrpersonnel ON hrpersonnel.EmpID = hrtpost.EmpID
	WHERE OfficeID = '".$q."'  
	AND hrtpost.IsActive=1 
	AND hrtpost.EmpID=0
	AND hrtdesignation.DesignationID NOT IN (1,2,3,4,5,6,7,8)
	ORDER BY hrtdesignation.OrderID ASC";
	} elseif($_SESSION['sessUserType']==6) {
	$sql= "SELECT PostID, PostName, hrtpost.EmpID as isvacant, hrtdesignation.OrderID,hrpersonnel.FullName 
	FROM hrtpost 
	Inner join hrtdesignation on hrtdesignation.DesignationID=hrtpost.DesignationID
	LEFT JOIN hrpersonnel ON hrpersonnel.EmpID = hrtpost.EmpID
	WHERE OfficeID = '".$q."'  
	AND hrtpost.IsActive=1
	AND hrtdesignation.DesignationID IN (1,2,3,4,5,6,7,8)
	ORDER BY hrtdesignation.OrderID ASC";	
	} else {
	$sql= "SELECT PostID, PostName, hrtpost.EmpID as isvacant, hrtdesignation.OrderID,hrpersonnel.FullName 
	FROM hrtpost 
	Inner join hrtdesignation on hrtdesignation.DesignationID=hrtpost.DesignationID
	LEFT JOIN hrpersonnel ON hrpersonnel.EmpID = hrtpost.EmpID
	WHERE OfficeID = '".$q."'  
	AND hrtpost.IsActive=1
	ORDER BY hrtdesignation.OrderID ASC";
	}
	$result = mysqli_query($conn, $sql);
	
	echo "<input type='hidden' name='cboZone' value=".$q.">";

	echo "<select name='cboPost' style='width:470px;' size='10'>";
	$sl=0;
	while($row = mysqli_fetch_array($result)) { $sl=$sl+1; 
	//if($row['isvacant']==0) {
		echo "<b><option value=" . $row['PostID'] . ">" .$sl.". ".$row['PostName'] . "</option></b>";
	//}
	//else {
		echo "<option value=" . $row['PostID'] . ">" .$sl.". <b>".$row['FullName']."</b> -- ". $row['PostName'] . "</option><br>";
	//	}
	}
	echo "</select>";
	/*echo "<br><br> <b>List of Vacant Posts</b> ";
	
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
								AND hrtdesignation.DesignationID=7
								AND hrtoffice.OfficeID=".$q." Order by PostName ASC";
	$QueryVacantSince=mysqli_query($conn, $sqlVacantSince) or die(mysqli_error($conn));
?>
<table>
<?php while($row=mysqli_fetch_array($QueryVacantSince)) {?>
<tr><td><?php echo $row['PostID']." </td><td> ".$row['PostName'];?></td></tr>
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
	LEFT JOIN db_hr.hrofficial ON db_hr.hrpersonnel.EmpID=db_hr.hrofficial.EmpID  
	LEFT JOIN db_hr.hrtdesignation ON db_hr.hrtdesignation.DesignationID=db_hr.hrofficial.CurrentDesignationID 
	LEFT JOIN db_hr.hrtpost ON db_hr.hrtpost.EmpID = db_hr.hrpersonnel.EmpID
	LEFT JOIN db_hr.hrtoffice ON db_hr.hrtoffice.OfficeID = db_hr.hrtpost.OfficeID
	LEFT JOIN db_hr.hrjobstatus ON db_hr.hrjobstatus.ID = db_hr.hrofficial.JobStatusID
	WHERE db_hr.hrtoffice.OfficeID=".$q." AND hrtdesignation.DesignationID=7 Order by hrtdesignation.OrderID ASC";
$result1=mysqli_query($conn, $query1) or die(mysqli_error($conn));
$count=0;
while($row1=mysqli_fetch_array($result1)) {
$count=$count+1;	
echo $count.'.&nbsp;<span style="color:red;">'.$row1['FullName']."</span>";?><br /><?php echo $row1['PostName'];?><br /><br />	
<?php } */?>  