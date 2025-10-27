<?php
	ob_start();
	session_start();
	//session_cache_expire (30);
	include_once("common/connection.php");

if(($_POST['first_num']+$_POST['second_num'])==$_POST['answer']) {
	if(isset($_POST['btnSubmit'])) {
		$mobile = $_POST['txtPhoneNumber'];
		$strLogin = "SELECT * FROM secuser WHERE UserName='".$_POST['txtUserName']."' AND Mobile='$mobile'";
		$resultLogin = mysqli_query($conn,$strLogin);
		if(mysqli_num_rows($resultLogin) != 0) {
			$rsLogin = mysqli_fetch_assoc($resultLogin);
			$_SESSION['sessUserName'] = $_POST['txtUserName'];
			$_SESSION['sessUserType'] = $rsLogin['UserType'];
			$_SESSION['OfficeID'] = $rsLogin['OfficeID'];
			$_SESSION['SecUserName'] = $rsLogin['UserName'];
						
			
			$UserName = $_POST['txtUserName'];
			$Mobile = $mobile;
			$otp = sprintf("%06d", rand(0, 999999)); // Generate 6-digit OTP
			$date = date('Y-m-d');
			date_default_timezone_set("Asia/Dhaka");
			$time = date("h:i:s");
				
			$query = mysqli_query($conn, "INSERT INTO seclog(UserName, OTP, Mobile, Remarks, LogDate, LogTime) 
                                   VALUES('$UserName', '$otp', '$Mobile', 'Login', '$date', '$time')");
			
			// Send OTP via SMS
			$message = "PWD HRIS OTP is ".$otp." for login to the HRIS system.";
            $tomobile =  $mobile;
            
           $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.sms.net.bd/sendsms',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array('api_key' => '69yV6wOVxr7ptEL6Hx54KHBGDu1B96Z7l0ZPG1ht', 'msg' => $message, 'to' => $tomobile),
            ));
            $response = curl_exec($curl);
            curl_close($curl);  
			
			mysqli_close($conn);
			header('Location:checkOTPReport.php');
			
		}
		else {
			header("Location: indexReportViewer.php?err=Invalid login information. Please send a mail to programmer@pwd.gov.bd");
		}
	}
}
else {
			header("Location: indexReportViewer.php?err=Your given number is incorrect!");
		}
?>