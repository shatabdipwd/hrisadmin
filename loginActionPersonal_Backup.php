<?php
	ob_start();
	session_start();
	//session_cache_expire (30);
	include_once("common/connection.php");


/*echo $_POST['txtUserName'];
echo $name=strtolower(str_replace(' ', '', $_POST['txtUserName']));
exit();*/

	if(isset($_POST['btnSubmit'])) {
$strLogin = "SELECT * FROM hrpersonnel WHERE FullName='".$_POST['txtUserName']."' AND Password='".md5($_POST['txtPassword'])."'";
$resultLogin = mysqli_query($conn, $strLogin);
		
			
		//$strLogin = "SELECT * FROM secuser WHERE UserName='".$_POST['txtUserName']."' AND UserPassword='".md5($_POST['txtPassword'])."'";
		//$resultLogin = mysqli_query($conn, $strLogin);
		if(mysqli_num_rows($resultLogin) != 0) {
			$_SESSION['sessUserName'] = $_POST['txtUserName'];
			$rsLogin = mysqli_fetch_assoc($resultLogin);
			//$_SESSION['sessUserType'] = $rsLogin['UserType'];
			$_SESSION['sessUserType']= 6;
			//$_SESSION['OfficeID'] = $rsLogin['OfficeID'];
			$_SESSION['sessEmpID'] = $rsLogin['EmpID'];
			$_SESSION['sessGradationNo'] = $rsLogin['GradationNo'];
			$_SESSION['sessFullName'] = $rsLogin['FullName'];
			mysqli_close($conn);
			header('Location: home.php');
		}
		else {
			header("Location: index.php?err=Invalid Login Information");
		}
	}
?>