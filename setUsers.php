<?php
	/***** use this code for is login check and user type check**********/
	/****
	type = 1 = Administrator
	type = 2 = Class 1
	type = 3 = Class 2
	type = 4 = Officer
	****/

	include_once("common/access.php");
	if(!access_control(1)) {
		header("Location: msgAccess.php");
		exit();
	}
  /***** end of security checking *******/



	if(isset($_POST['save'])){
		include_once("common/connection.php");
		$date				= date("Y-m-d H:i:s");
		$txtUserName		= fFormatString($_POST['UserName']);
		$txtUserPassword	= fFormatString($_POST['UserPassword']);
		$iUserType			= $_POST['UserType'];
		$OfficeID			= $_POST['OfficeID'];

		$msg="";
		$err="";

		if(empty($_POST['edit_id'])) {
		/********* Insertion ***************/
		$sql="SELECT * FROM secuser WHERE UserName='".$_POST['UserName']."'";
		$result=mysqli_query($conn, $sql);
		$num_rows=mysqli_num_rows($result);

		if($num_rows > 0)
			$err ="This record is already insterted.";

		if($err == ""){
			//$date= strftime("%Y-%m-%d", time());

			$queryInsert = "INSERT INTO secuser (UserName, UserPassword, UserType, DateTimeInserted, OfficeID)
				VALUES ('".$txtUserName."', '".md5($txtUserPassword)."', ".$iUserType.", '".$date."',".$OfficeID.")";

			//echo $queryInsert."<br />";
			$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  

			if($InsertIntoDatabase) 
				$msg="Saved successfully";	
			else 
				$err="Error in saving information";
		}	
	  /*********insertion end***************/
	} else {
		/*********update***************/
		if($err == "") {
		//$date= strftime("%Y-%m-%d", time());

		if($_POST['UserPassword'] == "")
			$queryInsert = "UPDATE secuser SET UserName='".$txtUserName."', UserType=".$iUserType.", DateTimeUpdated='".$date."', 
			OfficeID=".$OfficeID." WHERE UserName='".$_POST['edit_id']."'";
		else
			$queryInsert = "UPDATE secuser SET UserName='".$txtUserName."', UserPassword='".md5($txtUserPassword)."', UserType=".$iUserType.", DateTimeUpdated='".$date."', OfficeID=".$OfficeID." WHERE UserName='".$_POST['edit_id']."'";

			//echo $queryInsert."<br />";
			  $InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  
			  
			  if($InsertIntoDatabase) 
				  $msg="Saved successfully";	
			  else 
				  $err="Error in saving information";
		  }	
	  } 
	  /*********update end***************/
  }
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<script src="common/prototype.js"></script>
	<script type="text/javascript">
		function checkEmpty(){
			if($('UserName').value==''){
				alert('Please enter a User name');
				return 	false;
			}
			if($('edit_id').value==''){
				if($('UserPassword').value=='' || $('ConfPassword').value==''){
					alert('Please fill up the password fields');
					return 	false;
				}
				if($('UserPassword').value != $('ConfPassword').value){
					alert('Please re-enter the same password');
					return 	false;
				}
			}
			else {
				if($('UserPassword').value!='' || $('ConfPassword').value!=''){
					if($('UserPassword').value != $('ConfPassword').value){
						alert('Please re-enter the same password');
						return 	false;
					}
				}
			}
			return true;
		}

		function getRecord(id){
			var parms = 'UserName='+id;
			var add_temp = new Ajax.Request('ajaxRequest.php', {method: 'post', parameters: parms,onComplete: infoDetail});
		}

		function infoDetail(re_id){
			if(re_id.responseText) {
				res=re_id.responseText.split("#!#");

				$('edit_id').value=res[0];
				$('UserName').value=res[0];
				$('UserType').value=res[1];
				$('OfficeID').value=res[2];
				$('entry-header').innerHTML="Edit User";
				
				$('UserName').focus();
			}
		}

		function addNew(){
			$('edit_id').value="";
			$('UserName').value="";
			$('UserType').value=1;
			$('entry-header').innerHTML="Create User";
			
			$('UserName').focus();
		}
	</script>
</head>

<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("setUsersBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>