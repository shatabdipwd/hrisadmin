<?php
	session_start();
	function access_control($type){
		if(!isset($_SESSION['sessUserName'])){
			header("Location: index.php");
			exit();
		}

		if($_SESSION['sessUserType'] == $type)
			return true;
		else
			return false;
	}
?>