<?php
	ob_start();
	session_start();
	//session_cache_expire (30);
	include_once("common/connection.php");


 // changing password section //

 if(isset($_REQUEST['changepass']))

{

		$UserName = $_SESSION['SecUserName'];
		$oldpass= MD5($_REQUEST['oldpass']);
		$newpassword= $_REQUEST['newpass'];

		$sql="SELECT secuser.* FROM secuser WHERE UserName='".$UserName."'";
		$query=mysqli_query($conn, $sql) or die(mysqli_error($conn));
		$query_data=mysqli_fetch_assoc($query);
		$passchk=$query_data['UserPassword'];


			if($passchk==$oldpass)

			{
				$edit="UPDATE secuser SET  UserPassword=MD5('$newpassword')  WHERE UserName='".$UserName."'";
				$edit_info=mysqli_query($conn, $edit) or die(mysqli_error($conn));

				

					if($edit_info) 

						{

						  echo "<script>location.replace('changePasswordForAdmin.php?msg=Password has been Changed !');</script>";

						  exit();

						}

							

							

			

			}//if

			else

			{

			

		 echo "<script>location.replace('changePasswordForAdmin.php?msg=Enter Valid Old Password');</script>";

		 exit();

			}

	

	



}//isset
?>