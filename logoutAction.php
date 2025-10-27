<?php include_once("common/header.php"); ?>
<?php
	$_SESSION['sessEmpID'] = "";
	$_SESSION['sessGradationNo'] = "";
	$_SESSION['sessFullName'] = "";
	$_SESSION['sessUserName'] = "";
	$_SESSION['sessUserType'] = "";

	$_SESSION['sessEmpID'] = NULL;
	$_SESSION['sessGradationNo'] = NULL;
	$_SESSION['sessFullName'] = NULL;
	$_SESSION['sessUserName'] = NULL;
	$_SESSION['sessUserType'] = NULL;
	
	
/*	session_unregister($_SESSION['sessEmpID']);
	session_unregister($_SESSION['sessGradationNo']);
	session_unregister($_SESSION['sessFullName']);
	session_unregister($_SESSION['sessUserName']);
	session_unregister($_SESSION['sessUserType']);
*/
	session_destroy();
	session_unset();


	mysqli_close($conn);
	header('Location: index.php');	
?>
