<?php
if(isset($_POST['save'])){
	include_once("common/connection.php");
	$msg="";
	$err="";


	if(empty($_POST['edit_id'])) {
	/*********insertion***************/
		$sql="SELECT * FROM hrtleavetype WHERE LeaveName='".$_POST['LeaveName']."'";
		$result=mysqli_query($conn, $sql);
		$num_rows=mysqli_num_rows($result);

		if($num_rows > 0)
			$err ="This record is already insterted.";

		  if($err == ""){
			  $queryInsert = "INSERT INTO hrtleavetype (LeaveName)
						VALUES ('".$_POST['LeaveName']."')";

			  //echo $queryInsert."<br />";
			  $InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  

			  if($InsertIntoDatabase) 
				  $msg="Saved successfully.";	
			  else 
				  $err="Error in saving information.";
		  }	
	  /*********insertion end***************/
	  }	
	  else {
	  /*********update***************/
		  $sql="SELECT * FROM hrtleavetype WHERE LeaveName='".$_POST['LeaveName']."' AND LeaveTypeID <>".$_POST['edit_id'];
		  $result=mysqli_query($conn, $sql);
		  $num_rows=mysqli_num_rows($result);
		  
		  if($num_rows > 0)
			  $err ="This record is already insterted.";
		  
		  if($err == ""){
			  $queryInsert = "UPDATE hrtleavetype SET LeaveName='".$_POST['LeaveName']."' WHERE LeaveTypeID=".$_POST['edit_id'];
		
			  $InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  
			  
			  if($InsertIntoDatabase) 
				  $msg="Saved successfully.";	
			  else 
				  $err="Error in saving information.";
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
			if($('LeaveName').value==''){
				alert('Please enter a Leave Type name');
				return 	false;
			}
			return true;
		}
		function getRecord(id){
			var parms = 'LeaveTypeID='+id;
			var add_temp = new Ajax.Request('ajaxRequest.php', {method: 'post', parameters: parms,onComplete: infoDetail});
		}
		function infoDetail(re_id){
			if(re_id.responseText) {
				res=re_id.responseText.split("#!#");

				$('edit_id').value=res[0];
				$('LeaveName').value=res[1];
				$('entry-header').innerHTML="Edit Leave Type";
				
				$('LeaveName').focus();
			}
		}
		function addNew(){
			$('edit_id').value="";
			$('LeaveName').value="";
			$('entry-header').innerHTML="Create Leave Type";
			
			$('LeaveName').focus();
		}
	</script>
</head>

<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("setLeaveTypeBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>