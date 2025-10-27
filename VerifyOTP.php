<?php
session_start();
include_once("common/connection.php");

if(isset($_POST['btnSubmit'])) {
    $UserName = $_SESSION['sessUserName'];
    $entered_otp = $_POST['txtOTP'];

    // Verify OTP and update status only
    $verify_query = mysqli_query($conn, "SELECT * FROM seclog WHERE UserName='$UserName' AND Status=0 AND OTP='$entered_otp'");

    if (mysqli_num_rows($verify_query) > 0) {
	$update_status = mysqli_query($conn, "UPDATE seclog SET Status=1 WHERE UserName='$UserName'");
	header('Location: home.php');
			
			/*if((md5($_POST['txtUserName']))== ($rsLogin['UserPassword']))
			{
				header("Location: changePasswordForAdmin.php?msg=Please change your initial password first");
				exit();
			}  */
		
		
        // Update only status to 1, keep OTP in database
       /* $update_status = mysqli_query($con, "UPDATE users SET status=1 WHERE userEmail='$email'");

        if ($update_status) {
            unset($_SESSION['temp_email']);
            echo "<script>
                alert('Account verified successfully! You can now login.');
                window.location.href='../index.php';
            </script>";
            exit();
        } else {
            $error = "Verification failed. Please try again.";
        }
    } else {
        $error = "Invalid OTP. Please try again.";
    } */

}
}
?>

