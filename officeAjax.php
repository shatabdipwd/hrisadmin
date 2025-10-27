<?php
	include_once("common/connection.php");

	if(isset($_POST['office_id'])){
		$res='';
		$option='';

		$sqlZone	= "SELECT * FROM hrtoffice WHERE OfficeID=".$_POST['office_id'];
		$resultZone	= mysqli_query($conn, $sqlZone);

		$rsZone = mysqli_fetch_array($resultZone);
		$values=$rsZone['OfficeID']."#!#".$rsZone['OfficeName']."#!#".$rsZone['Phone']."#!#".$rsZone['Fax']."#!#".$rsZone['OEmail'];



		if($rsZone['ZoneID']==0 && $rsZone['CircleID']==0 && $rsZone['DivisionID']==0)
			$option='none';
		elseif($rsZone['ZoneID']<>0 && $rsZone['CircleID']==0 && $rsZone['DivisionID']==0){
			$query='ZoneID=0 AND CircleID=0 AND DivisionID=0';
			$option ='<b>Zone Name:</b>&nbsp;&nbsp;<select name="ZoneID"  id="editZoneID">';
			$parent=$rsZone['ZoneID'];
		}
		elseif($rsZone['ZoneID']==0 && $rsZone['CircleID']<>0 && $rsZone['DivisionID']==0){
			$query='ZoneID<>0 AND CircleID=0 AND DivisionID=0';
			$option ='<b>Circle Name:</b>&nbsp;&nbsp;<select name="CircleID" id="editCircleID">';
			$parent=$rsZone['CircleID'];
		}
		elseif($rsZone['ZoneID']==0 && $rsZone['CircleID']==0 && $rsZone['DivisionID']<>0){
			$query='ZoneID=0 AND CircleID<>0 AND DivisionID=0';
			$option ='<b>Division Name:</b>&nbsp;&nbsp;<select name="DivisionID" id="editDivisionID">';
			$parent=$rsZone['DivisionID'];
		}

		if($option != 'none'){
			$option .='<option value="0">--Select one--</option>';

		$sqlZone	= "SELECT * FROM hrtoffice WHERE $query ORDER BY OfficeName";
		$resultZone	= mysqli_query($conn, $sqlZone);

		while ($rsZone = mysqli_fetch_array($resultZone)) {
			if($rsZone['OfficeID'] == $parent){
				$option .='<option value="'.$rsZone['OfficeID'].'" selected="selected">'.$rsZone['OfficeName'].'</option>';
			} else {
				$option .='<option value="'.$rsZone['OfficeID'].'">'.$rsZone['OfficeName'].'</option>';
			}
			$option .='</select>';
		}

	$res=$option."#!#";
	$res .=$values;
	echo $res;
}
?>