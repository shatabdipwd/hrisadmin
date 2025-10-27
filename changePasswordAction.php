<?php
	ob_start();
	session_start();
	//session_cache_expire (30);
	include_once("common/connection.php");


 // changing password section //

 if(isset($_REQUEST['changepass']))

{

		$userid = $_SESSION['sessEmpID'];
		
		$oldpass= MD5($_REQUEST['oldpass']);

		$newpassword= $_REQUEST['newpass'];


		 $sql="SELECT hrpersonnel.EmpID, hrpersonnel.FullName, hrpersonnel.Password
				FROM hrpersonnel 
				WHERE EmpID=".$userid;
		$query=mysqli_query($conn, $sql) or die(mysqli_error($conn));
		$query_data=mysqli_fetch_assoc($query);
		

		$passchk=$query_data['Password'];

				

				

			if($passchk==$oldpass)

			{

				$edit="UPDATE hrpersonnel SET  Password=MD5('$newpassword')  WHERE EmpID=$userid";
				$edit_info=mysqli_query($conn, $edit) or die(mysqli_error($conn));

				

					if($edit_info) 

						{

						  echo "<script>location.replace('changePassword.php?msg=Password has been Changed !');</script>";

						  exit();

						}

							

							

			

			}//if

			else

			{

			

		 echo "<script>location.replace('changePassword.php?msg=Enter Valid Old Password');</script>";

		 exit();

			}

	

	



}//isset
?>