<?php
	ob_start();
	session_start();
	//session_cache_expire (30);
	include_once("common/connection.php");


 // changing password section //

 if(isset($_REQUEST['changepass']))

{
		$userid = $_SESSION['sessEmpID'];
		$newpassword= $_REQUEST['newpass'];
		
		$edit="UPDATE hrpersonnel SET  Password=MD5('$newpassword')  WHERE EmpID=$userid";
		$edit_info=mysqli_query($conn, $edit) or die(mysqli_error($conn));

		if($edit_info) 
	
			{
	
			  echo "<script>location.replace('changePasswordByAdmin.php?msg=Password has been Changed !');</script>";
	
			  exit();
	
			}
			
			else {
				
				echo "<script>location.replace('changePasswordByAdmin.php?msg=Please Try Again !');</script>";
	
			  exit();
				
			}

	

	

	



}//isset
?>