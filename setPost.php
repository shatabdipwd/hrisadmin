<?php
  if(isset($_POST['post_save'])){
      include_once("common/connection.php");

	  $msg="";
	  $err="";

	  if($_POST['post_edit']=='add') {
	      $sql="SELECT * FROM hrtpost WHERE PostName='".$_POST['PostName']."' AND DesignationID=".$_POST['DesignationID']." AND OfficeID=".$_POST['OfficeID'];
		  $result=mysqli_query($conn, $sql);
		  $num_rows=mysqli_num_rows($result);

		  if($num_rows > 0)
		      $err ="This record is already insterted.";

		  if($err == ""){
			  $queryInsert = "INSERT INTO hrtpost (PostName, DesignationID, OfficeID, Phone, PhoneRes, PEmail, Fax, CivilEm, IsActive, SectionID)
						VALUES ('".$_POST['PostName']."', ".$_POST['DesignationID'].", ".$_POST['OfficeID'].", '".$_POST['Phone']."', '".$_POST['PhoneRes']."', '".$_POST['PEmail']."', '".$_POST['Fax']."', '".$_POST['civilem']."', '".$_POST['IsActive']."', '".$_POST['SectionID']."')";

			//echo $queryInsert."<br />";
			$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  
			  
			if($InsertIntoDatabase)
				  $msg="Post saved successfully.";
			  else 
				  $err="Error in saving Post.";
		  } 	
	  }
	  else{
	  		$queryUpdate = "UPDATE hrtpost SET PostName='".$_POST['PostName']."', DesignationID=".$_POST['DesignationID'].", Phone='".$_POST['Phone']."', PhoneRes='".$_POST['PhoneRes']."', PEmail='".$_POST['PEmail']."', Fax='".$_POST['Fax']."', CivilEm='".$_POST['civilem']."', IsActive='".$_POST['IsActive']."', SectionID='".$_POST['SectionID']."' WHERE PostID=".$_POST['post_edit'];

			//echo $queryInsert."<br />";
			$UpdateDatabase	= mysqli_query($conn, $queryUpdate) or die(mysqli_error($conn));  

			if($UpdateDatabase) 
				$msg="Post saved successfully";	
			else 
				$err="Error in saving Post.";
	  }  
  }
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Human Resource Management</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	
<!--	<script src="posting_selpost.js"></script>-->
	<script src="common/prototype.js"></script>
	<script language="javascript">
	function setfocus() {
		document.frmPosting.cboZone.focus();
	}
	</script>

	<script type="text/javascript">
	function showPostEntry(){
		document.getElementById('post-entry').style.display='block';
		document.getElementById('post_edit').value='add';
		document.getElementById('PostName').value='';
		document.getElementById('DesignationID').value='';
	}

	function hidePostEntry(){
		document.getElementById('post-entry').style.display='none';
		document.getElementById('post_edit').value='add';
		document.getElementById('PostName').value='';
		document.getElementById('DesignationID').value='';
	}


	function listPosts(officeid){
		//var parms = 'office_id='+document.getElementById('cboZone').value;
		var parms = 'office_id='+officeid;
		var add_temp = new Ajax.Request('setPostList.php', {method: 'post', parameters: parms,onComplete: showListPost});
	}

	function showListPost(re_id){
		if(re_id.responseText) {
			hidePostEntry();
			document.getElementById('post_list_table').innerHTML=re_id.responseText;
		}
	}

	function editPost(id){
		var parms = 'post_id='+id;
		var add_temp = new Ajax.Request('setPostList.php', {method: 'post', parameters: parms,onComplete: postDetail});
	}

	function postDetail(re_id){
		if(re_id.responseText) {
			res=re_id.responseText.split("#!#");
			document.getElementById('post_edit').value=res[0];
			document.getElementById('PostName').value=res[1];
			document.getElementById('DesignationID').value=res[2];
			document.getElementById('Phone').value=res[3];
			document.getElementById('PhoneRes').value=res[4];
			document.getElementById('Fax').value=res[5];
			document.getElementById('PEmail').value=res[6];
			document.getElementById('CivilEm').value=res[7];
			document.getElementById('IsActive').value=res[8];
			document.getElementById('SectionID').value=res[9];
			document.getElementById('post-entry').style.display='block';
		}
	}



	function checkEmpty(){
		if(document.getElementById('PostName').value ==''){
			alert('Enter Post Name.');
			return false;
		}

		if(document.getElementById('DesignationID').value ==''){
			alert('Select Equivalant Designation.');
			return false;
		}

		if(document.getElementById('OfficeID').value ==''){
			alert('Select an Office.');
			return false;
		}

		return true;
	}
	</script>
    
<script language="javascript">
function confirmDelete() {
return confirm("Are you sure you want to delete this Post?");	
}
</script>

</head>

<body onLoad="setfocus();">
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:125px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("setPostBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>