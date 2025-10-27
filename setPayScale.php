<?php
	if(isset($_POST['save'])){
		include_once("common/connection.php");
		$msg="";
		$err="";

		if(empty($_POST['edit_id'])) {
		/*********insertion***************/
			$sql="SELECT * FROM hrtpayscale WHERE PayScaleName='".$_POST['PayScaleName']."'";
			$result=mysqli_query($conn, $sql);
			$num_rows=mysqli_num_rows($result);

			if($num_rows > 0)
				$err ="This record is already insterted.";

			if($err == "") {
				$queryInsert = "INSERT INTO hrtpayscale (PayScaleName)
				VALUES ('".$_POST['PayScaleName']."')";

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
			$sql="SELECT * FROM hrtpayscale WHERE PayScaleName='".$_POST['PayScaleName']."' AND PayScaleID <>".$_POST['edit_id'];
			$result=mysqli_query($conn, $sql);
			$num_rows=mysqli_num_rows($result);
	  
			if($num_rows > 0)
				$err ="This record is already insterted.";

			if($err == ""){
				$queryInsert = "UPDATE hrtpayscale SET PayScaleName='".$_POST['PayScaleName']."' WHERE PayScaleID=".$_POST['edit_id'];
				$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  
			  
			if($InsertIntoDatabase) 
				$msg="Saved successfully.";	
			else 
				$err="Error in saving information.";
			}	
		/*********update end***************/
		}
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
			if($('PayScaleName').value==''){
				alert('Please enter a Pay Scale Name');
				return 	false;
			}
			return true;
		}
		function getRecord(id){
			var parms = 'PayScaleID='+id;
			var add_temp = new Ajax.Request('ajaxRequest.php', {method: 'post', parameters: parms,onComplete: infoDetail});
		}
		function infoDetail(re_id){
			if(re_id.responseText) {
				res=re_id.responseText.split("#!#");

				$('edit_id').value=res[0];
				$('PayScaleName').value=res[1];
				$('entry-header').innerHTML="Edit Pay Scales";
				
				$('PayScaleName').focus();
			}
		}
		function addNew(){
			$('edit_id').value="";
			$('PayScaleName').value="";
			$('entry-header').innerHTML="Create Pay Scale";
			
			$('PayScaleName').focus();
		}
		
		function confirmDelete() {
		return confirm("Are you sure you want to delete this Pay Scale?");	
		}
		
	</script>
</head>

<body>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("setPayScaleBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>