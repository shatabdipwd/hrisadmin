<?php
	include_once("common/connection.php");

	$msg="";
	$err="";

	if(!isset($_POST['ZoneID']))
		$_POST['ZoneID']=0;
	if(!isset($_POST['CircleID']))
		$_POST['CircleID']=0;
	if(!isset($_POST['DivisionID']))
		$_POST['DivisionID']=0;
  
	/*********office insertion***************/
	if(isset($_POST['office_save'])){

	$sql="SELECT * FROM hrtoffice WHERE ZoneID=".$_POST['ZoneID']." AND CircleID=".$_POST['CircleID']." AND DivisionID=".$_POST['DivisionID']." AND OfficeName='".$_POST['OfficeName']."'";
	$result=mysqli_query($conn, $sql);
	$num_rows=mysqli_num_rows($result);

	if($num_rows > 0)
		$err ="This record is already insterted.";

	if($err == ""){
		$queryInsert = "INSERT INTO hrtoffice (
			OfficeName, ZoneID, CircleID, DivisionID, Phone, Fax, OEmail)
			VALUES ('".$_POST['OfficeName']."', ".$_POST['ZoneID'].", ".$_POST['CircleID'].", ".$_POST['DivisionID'].", '".$_POST['Phone']."', '".$_POST['Fax']."', '".$_POST['OEmail']."')";

		  //echo $queryInsert."<br />";
		  $InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  
		  
		  if($InsertIntoDatabase) 
			  $msg="Saved successfully.";	
		  else 
			  $err="Error in saving information.";
	  }		 
  }
  /*********office insertion end***************/
  
  
  /*********office update***************/
  if(isset($_POST['office_update'])){
         $queryInsert = "UPDATE hrtoffice SET
						OfficeName='".$_POST['OfficeName']."', ZoneID=".$_POST['ZoneID'].", CircleID=".$_POST['CircleID'].", DivisionID=".$_POST['DivisionID'].", Phone='".$_POST['Phone']."', Fax='".$_POST['Fax']."', OEmail='".$_POST['OEmail']."' WHERE OfficeID=".$_POST['OffID'];
						
	
		  //echo $queryInsert."<br />";
		  $InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  
		  
		  if($InsertIntoDatabase) 
			  $msg="Saved successfully.";	
		  else 
			  $err="Error in saving information.";
  
  }
  
  /*********office update end***************/
  
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<link rel="stylesheet" type="text/css" href="common/hr2.css" />
	<link rel="stylesheet" type="text/css" href="common/calendar.css" />
	
<!--	<script src="posting_selpost.js"></script>-->
	<script src="common/prototype.js"></script>
	
	<script language="javascript">
	function setfocus() {
		//document.frmPosting.cboZone.focus();
	}
	</script>

	<script type="text/javascript">
		/**********office*************/
		/*var sel_edit=1;*/
		var cur_pos=1;
		var off_arr=new Array('','Office','Zone','Circle','Division','Sub-Division');

		function showOffice(id){
			if($('office-entry').style.display == 'none'){
				$('office-entry').style.display='block';
				$('office-edit').style.display='none';
			}

			$('officebox_'+cur_pos).style.display='none';
			cur_pos=id;
			$('officebox_'+cur_pos).style.display='block';
			$('office_heading').innerHTML='Select '+off_arr[cur_pos]+":";
			$('office_title').innerHTML=off_arr[cur_pos+1]+" Name:";	
		}

		function showEditPane(){
			$('office-entry').style.display='none';
			$('office-edit').style.display='block';
		}


		function checkEmpty(){
			if(cur_pos != 1 && cur_pos != 5){
				if($(off_arr[cur_pos]+'ID').value=='0'){
					alert("Please select a "+ off_arr[cur_pos]);
					return 	false
				}	
			}

			if($('OfficeName').value==''){
				alert('Please enter a '+off_arr[cur_pos+1]+' name');
				return 	false;
			}
			return true;
		}

		function editOffice(){
			if($('cboZone').value=='0'){
				alert('Please select an office.');
				return;	
			}

			var parms = 'office_id='+$('cboZone').value;
			var add_temp = new Ajax.Request('officeAjax.php', {method: 'post', parameters: parms,onComplete: officeDetail});
			
		}

		function officeDetail(re_id){
			if(re_id.responseText) {
				res=re_id.responseText.split("#!#");
				
				if(res[0] =='none')
					$('parent').innerHTML='';
				else
					$('parent').innerHTML=res[0];
				
				
				$('offID').value=res[1];
				$('editOfficeName').value=res[2];
				$('editPhone').value=res[3];
				$('editFax').value=res[4];
				$('editOEmail').value=res[5];
				
			}
		}

		function editCheckEmpty(){
			if(sel_edit != 1){
				if($('edit'+off_arr[sel_edit]+'ID').value=='0'){
					alert("Please select a "+ off_arr[sel_edit]);
					return 	false
				}	
			}

			if($('editOfficeName').value==''){
				alert('Please enter a '+off_arr[sel_edit+1]+' name');
				return 	false;
			}
			
			return true;
		}	
	</script>
</head>

<body onLoad="showEditPane();">
<table align="center" cellpadding="5" cellspacing="0" border="1" width="100%">
<tr><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px">
		
		<table align="left" border="0">
			<!-- Page Caption -->
			<tr>
				<td colspan="2">
					<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
						<tr><td><h3>Create or Edit PWD Offices:</h3></td></tr>
						
					</table>
				</td>
			</tr>
			<!-- Page Caption -->

			<form name="frmOfiice" action="office.php" method="post" onsubmit="return checkEmpty();">
			<tr height="25">
				<td><b>Select Office Type:</b>
					<input type="radio" name="type" checked="checked" value="1" onclick="showOffice(1)" />&nbsp;Zone
					<input type="radio" name="type" value="2" onclick="showOffice(2)" />&nbsp;Circle
					<input type="radio" name="type" value="3" onclick="showOffice(3)"  />&nbsp;Division
					<input type="radio" name="type" value="4" onclick="showOffice(4)" />&nbsp;Sub-division
					<!--<input type="radio" name="type" value="5" onclick="showOffice(5)" />&nbsp;Edit Office-->
					&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" onclick="showEditPane()"><b>Edit Office</b></a>
				</td>
				<td align="right">
				<?php 
					if($err!=""){ echo '<strong style="color:#FF0000">'.$err.'</strong>'; }
					elseif($msg!=""){ echo '<strong style="color:#00CC00">'.$msg.'</strong>'; }	
				?>
				</td>
			</tr>
			
			<!-- Data Editing Form               -->
			<tr><td colspan="2">

					<table cellpadding="2" cellspacing="0" border="0" width="100%" id="office-entry">
						<tr bgcolor="#999999">
							<td style="width:420px"><b id="office_heading"></b></td>
							<td style="width:380px"><b>Create Zone:</b></td>
						</tr>
						<!-- Select Offices START -->
						<tr>
							<td valign="top" style="border-right:1px solid #999999;">
								<div id="officebox_1">
									<b>Enter Zone Office info. in the right pane:</b>
								</div>
								
								<div id="officebox_2" style="display:none">
									<select name="ZoneID" id="ZoneID" size="15">
										<?php
										$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
										$resultZone	= mysqli_query($conn, $sqlZone);
						
										while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
										<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
										<?php } ?>
									</select>
								</div>
								
								<div id="officebox_3" style="display:none">
									<select name="CircleID" id="CircleID" size="15">
										<?php
										$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
										$resultZone	= mysqli_query($conn, $sqlZone);
						
										while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
										<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
										<?php } ?>
									</select>
								</div>
								
								<div id="officebox_4" style="display:none">
									<select name="DivisionID" id="DivisionID" size="15">
										<?php
										$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName";
										$resultZone	= mysqli_query($conn, $sqlZone);
						
										while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
										<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
										<?php } ?>
									</select>
								</div>
							</td>
							
							
							<!-- Other Office Information START -->
							<td valign="top">
								<table border="0" cellpadding="5" cellspacing="0" width="100%" id="post-entry">
									<tr>
										<td width="40%" align="right"><b id="office_title">Zone Name:</b></td>
										<td width="60%" align="left"><input type="text" name="OfficeName" id="OfficeName"  /></td>
									</tr>
									<tr>
										<td align="right"><b>Phone:</b></td>
										<td align="left"><input type="text" name="Phone"  /></td>
									</tr>
									<tr>
										<td align="right"><b>Fax:</b></td>
										<td align="left"><input type="text" name="Fax"  /></td>
									</tr>
									<tr>
										<td align="right"><b>E-mail:</b></td>
										<td align="left"><input type="text" name="OEmail"  /></td>
									</tr>
									<tr>
										<td align="right">&nbsp;</td>
										<td align="left"><input type="submit" name="office_save" value="Save" style="width:60px;float:left;margin-right:5px;"  class="pointer_cursor" /></td>
									</tr>
								</table>
								
								
								
							</td>
							<!-- Other Posting Information END -->
						</tr>
						<!-- Select Offices END -->
					</table>
					</form>
					<form name="frmOfiiceEdit" action="office.php" method="post" onsubmit="return editCheckEmpty();">
					<div style="clear:both"><!-----></div>
					<table cellpadding="2" cellspacing="0" border="1" width="100%" id="office-edit" style="display:none;">
						<tr bgcolor="#999999">
							<td width="50%"><b id="office_heading">Select Office:</b></td>
							<td width="50%"><b>Edit Office:</b></td>
						</tr>
			
			
						<!-- Select Offices START -->
						<tr>
							<td valign="top" align="left">
								<div id="sel_box_wrap" ondblclick="editOffice()">
								<select name="cboZone" id="cboZone" style="width:400px" size="10">
								<?php
									$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
									$resultZone	= mysqli_query($conn, $sqlZone);
			
									while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
									<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['OfficeID'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>
			
									<?php }
									$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
									$resultZone	= mysqli_query($conn, $sqlZone);
			
									while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
									<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['OfficeID'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>
			
									<?php }
									$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName	";
									$resultZone	= mysqli_query($conn, $sqlZone);
			
									while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
									<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['OfficeID'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>
								<?php } 
									$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID<>0 ORDER BY OfficeName	";
									$resultZone	= mysqli_query($conn, $sqlZone);
			
									while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
									<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['OfficeID'] == $rsZone['OfficeID']) echo "selected"; ?> ><?php echo $rsZone['OfficeName']; ?></option>
								<?php } ?>
								</select>
							
								<span onclick="editOffice()" class="cancel_btn pointer_cursor" style="float:right;margin-right:10px;">Edit >></span></div>
							</td>
							
							
							<!-- Other Office Information START -->
							<td valign="top">
								<table border="0" cellpadding="5" cellspacing="0" width="100%" id="post-entry">
									<tr>
										<td width="100%" colspan="2" align="center"><div id="parent"></div></td>
									</tr>
									<tr>
										<td width="40%" align="right"><b id="office_title">Office Name:</b></td>
										<td width="60%" align="left"><input type="hidden" name="OffID" id="offID"  /><input type="text" name="OfficeName" id="editOfficeName"  /></td>
									</tr>
									<tr>
										<td align="right"><b>Phone:</b></td>
										<td align="left"><input type="text" name="Phone" id="editPhone"  /></td>
									</tr>
									<tr>
										<td align="right"><b>Fax:</b></td>
										<td align="left"><input type="text" name="Fax" id="editFax"  /></td>
									</tr>
									<tr>
										<td align="right"><b>E-mail:</b></td>
										<td align="left"><input type="text" name="OEmail" id="editOEmail"  /></td>
									</tr>
									<tr>
										<td align="right">&nbsp;</td>
										<td align="left"><input type="submit" name="office_update" value="Save" style="width:60px;float:left;margin-right:5px;"  class="pointer_cursor" /></td>
									</tr>
								</table>
					
						</td></tr>		
						</table>
			
			</form>
								
								
								
					</td>
					<!-- Other Posting Information END -->
				</tr>
				<!-- Select Offices END -->
			</table>
	</td>
</tr>
<tr><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>