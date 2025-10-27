<?php
	ob_start();
	session_start();
	//session_cache_expire (30);
	include_once("common/connection.php");

if(($_POST['first_num']+$_POST['second_num'])==$_POST['answer']) {
	if(isset($_POST['btnSubmit'])) {
	$strLogin = "SELECT hrpersonnel.* 
				FROM hrpersonnel
				INNER JOIN hrofficial ON hrofficial.EmpID=hrpersonnel.EmpID 
				WHERE NationalID=".$_POST['txtNationalID']."
				AND Password='".md5($_POST['txtPassword'])."' 
				AND hrofficial.JobStatusID!=2 
				AND hrofficial.JobStatusID!=3 
				AND hrofficial.JobStatusID!=4 
				AND hrofficial.JobStatusID!=10 
				AND hrofficial.JobStatusID!=15";
			
$resultLogin = mysqli_query($conn, $strLogin) or die(mysqli_error($conn));
//echo mysqli_num_rows($resultLogin);
//exit();
		
			
		//$strLogin = "SELECT * FROM secuser WHERE UserName='".$_POST['txtUserName']."' AND UserPassword='".md5($_POST['txtPassword'])."'";
		//$resultLogin = mysqli_query($conn, $strLogin);
		if(mysqli_num_rows($resultLogin) != 0) {
			$rsLogin = mysqli_fetch_assoc($resultLogin);
			$_SESSION['sessUserName'] = $rsLogin['FullName'];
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
			if($rsLogin['NationalID']=='')
			{
			header("Location: index.php?err=errornid");
			}
			header("Location: index.php?err=errorpass");
		}
	}
}
	else {
			header("Location: indexPersonal.php?err=Your given number is incorrect!");
		}
?>