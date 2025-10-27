<?php include_once("common/header.php"); ?>
<?php
	$_SESSION['sessEmpID'] = NULL;
	$_SESSION['sessGradationNo'] = NULL;
	$_SESSION['sessFullName'] = NULL;

	$_SESSION['sessEmpID'] = "";
	$_SESSION['sessGradationNo'] = "";
	$_SESSION['sessFullName'] = "";

	header('Location: generalInfo.php');
?>