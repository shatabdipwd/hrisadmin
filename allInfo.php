<?php
include_once("common/connection.php");
session_start();
	ob_start();
	//session_cache_expire (30);
	
	if($_POST['btnSearch'] != "") {
		if($_SESSION['sessUserType'] == 1 || $_SESSION['sessUserType'] == 2) {
			$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo='".fFormatString($_POST['txtSearchGradation'])."'";
		} else {
			$sqlSearch = "SELECT
					hrpersonnel.EmpID,
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrofficial.ClassID
				FROM
					hrpersonnel
				Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
				WHERE
					hrpersonnel.GradationNo = '".fFormatString($_POST['txtSearchGradation']) ."' AND hrofficial.ClassID = " . $_SESSION['sessUserType'];
				
		}
		$resultSearch = mysqli_query($conn, $sqlSearch);

		if(mysqli_num_rows($resultSearch) > 0) {
			$rsSearch = mysqli_fetch_array($resultSearch);
			$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
			$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
			$_SESSION['sessFullName'] = $rsSearch['FullName'];
			check_editing_access($rsSearch['ClassID']);
		} else {
			$_SESSION['sessEmpID'] = NULL;
			$_SESSION['sessGradationNo'] = NULL;
			$_SESSION['sessFullName'] = NULL;
		}
	}


		$sqlPersonnelUpd	= "SELECT EmpID FROM hrpersonnel WHERE EmpID=".$_SESSION['sessEmpID'];
		$resultPersonnelUpd	= mysqli_query($conn, $sqlPersonnelUpd);
		$rsPersonnelUpd		= mysqli_fetch_array($resultPersonnelUpd);
		$strUpdateAddress	= "allInfoUpdate.php?updateid=".$rsPersonnelUpd['EmpID'];

		header('Location: '.$strUpdateAddress);
	
?>