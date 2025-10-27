<?php include_once("common/connection.php");

	$q	= $_GET["q"];
	$sql= "SELECT OfficeID, ZoneID, CircleID, DivisionID FROM hrtoffice WHERE IsActive=1 AND OfficeID = ".$q;
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
	//parent offie type
	$POType = "";
	//sub office type
	$SOType = "";
	//store which type to display
	$DispType = "";

	if($row['ZoneID']==0 and $row['CircleID']==0 and $row['DivisionID']==0) {
		//selection is a zone, list circles
		$sql= "SELECT * FROM hrtoffice WHERE IsActive=1 AND ZoneID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Zone";
		$SOType = "Circle";
	}
	elseif($row['ZoneID']<>0) {
		//selection is a circle, list divisions
		$sql= "SELECT * FROM hrtoffice WHERE IsActive=1 AND CircleID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Circle";
		$SOType = "Division";
	}
	elseif($row['CircleID'] <> 0) {
		//selection is a division, list sub-divisions
		$sql= "SELECT * FROM hrtoffice WHERE IsActive=1 AND DivisionID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Division";
		$SOType = "Sub-Division";
	}
	
	elseif($row['DivisionID'] <> 0) {
		//selection is a Sub-division, list Sections
		$sql= "SELECT * FROM hrtoffice WHERE IsActive=1 AND SubDivisionID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Sub-Division";
		$SOType = "Section";
	}
	
	
	elseif($row['SubDivisionID'] <> 0) {
		//selection is a Section, show itself for editing
		$sql= "SELECT * FROM hrtoffice WHERE IsActive=1 AND OfficeID = ".$row['OfficeID']." OR OfficeID = ".$row['OfficeID'];
		$POType = "Section";
	}

	//listing sub offices
	$listresult = mysqli_query($conn, $sql);


	echo 	"<table border='1' style='border-collapse:collapse' bordercolor='#CC0000'><tr class='MenuCap'>
				<td align='left' style='width:240px'>Office Name</td>
				<td align='left' style='width:80px'>Type</td>
				<td style='width:70px' align='center' colspan='2'>Action</td>
			</tr>";

	while($listrow = mysqli_fetch_array($listresult)) {
		if($listrow['OfficeID'] == $row['OfficeID']) 
			$DispType = $POType;
		else
			$DispType = $SOType;
		echo	"<tr style='color:#CC0000'>
					<td align='left'>".$listrow['OfficeName']."</td>
					<td align='left'>".$DispType."</a></td>
					<td align='center'><a href='javascript:showEditScreen(".$listrow['OfficeID'].");' class='MenuLink'>Edit</a></td>
					<td><a onClick='return confirmDelete();' href='delete.php?type=office&oid=".$listrow['OfficeID']."'>Delete</a></td>
				</tr>";
	}
	echo "<tr><td colspan='3'></td><td align='center'><a href='javascript:showAddScreen(".$q.");' class='MenuLink'>Add</a></td>
		 </tr></table>";
?>
