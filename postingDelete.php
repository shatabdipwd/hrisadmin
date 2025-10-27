<?php
	include_once("common/connection.php");

	if(isset($_REQUEST['id'])) {
		$iPID	= $_REQUEST['id'];
	} else {
		$iPID	= 0;
	}

	$spDelete = "CALL spDelPosting(".$iPID.")";
	
	$Action	= mysqli_query($conn, $spDelete) or die(mysqli_error($conn));

	if($Action){
		mysqli_close($conn);
		header('Location: posting.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error in deleting posting information.</font>";
	}
?>