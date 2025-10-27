<?php
	if(isset($_POST['save'])){
		include_once("common/connection.php");
		$CodeNo		= fFormatString($_POST['CodeNo']);
		$CodeName		= fFormatString($_POST['CodeName']);
		$CodeNoBN		= fFormatString($_POST['CodeNoBN']);
		$CodeNameBN		= fFormatString($_POST['CodeNameBN']);


		$msg="";
		$err="";

		if(empty($_POST['edit_id'])) {
		/********* Insertion ***************/
		$sql="SELECT * FROM tbl_code WHERE CodeNo='".$_POST['CodeNo']."'";
		$result=mysqli_query($conn, $sql);
		$num_rows=mysqli_num_rows($result);

		if($num_rows > 0)
			$err ="This record is already insterted.";

		if($err == ""){
			//$date= strftime("%Y-%m-%d", time());

			$queryInsert = "INSERT INTO tbl_code(CodeNo, CodeName, CodeNoBN, CodeNameBN)
				VALUES ('".$CodeNo."','".$CodeName."','".$CodeNoBN."','".$CodeNameBN."')";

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

	$queryInsert = "UPDATE tbl_code SET CodeNo='".$CodeNo."', CodeName='".$CodeName."', CodeNoBN='".$CodeNoBN."', CodeNameBN='".$CodeNameBN."' WHERE CodeNo='".$_POST['edit_id']."'";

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
			var parms = 'CodeNo='+id;
			var add_temp = new Ajax.Request('ajaxRequest.php', {method: 'post', parameters: parms,onComplete: infoDetail});
		}

		function infoDetail(re_id){
			if(re_id.responseText) {
				res=re_id.responseText.split("#!#");
				
				$('edit_id').value=res[0];
				$('CodeNo').value=res[0];
				$('CodeName').value=res[1];
				$('CodeNoBN').value=res[2];
				$('CodeNameBN').value=res[3];
				$('entry-header').innerHTML="Edit Code";
				
				$('CodeNo').focus();
			}
		}

		function addNew(){
			$('edit_id').value="";
				$('CodeNo').value="";
				$('CodeName').value="";
				$('CodeNoBN').value="";
				$('CodeNameBN').value="";
			$('entry-header').innerHTML="Add New Code";
			
			$('UserName').focus();
		}
	</script>
</head>

<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("setCodeBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>