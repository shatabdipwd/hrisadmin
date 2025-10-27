<?php
session_start();
	ob_start();
	//session_cache_expire (30);
	include_once("common/connection.php");
	//$_SESSION['sessUserName']='admin';
	//$_SESSION['sessUserType']=1;
			echo $sqlSearch = "SELECT
					hrpersonnel.EmpID,
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrofficial.ClassID
				FROM
					hrpersonnel
				Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
				WHERE
					hrpersonnel.EmpID = '".fFormatString($_GET['rptid'])."'";
	
		$resultSearch = mysqli_query($conn, $sqlSearch);

		if(mysqli_num_rows($resultSearch) > 0) {
			$rsSearch = mysqli_fetch_array($resultSearch);
			$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
			$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
			$_SESSION['sessFullName'] = $rsSearch['FullName'];
			header('Location: generalInfoUpdate.php');
			//check_editing_access($rsSearch['ClassID']);
		} else {
			$_SESSION['sessEmpID'] = NULL;
			$_SESSION['sessGradationNo'] = NULL;
			$_SESSION['sessFullName'] = NULL;
		}
		?>