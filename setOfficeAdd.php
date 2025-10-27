<?php
	if(isset($_POST['btnSave'])){
		include_once("common/connection.php");
		$q = $_POST['OfficeID'];		

		$sql= "SELECT OfficeID, ZoneID, CircleID, DivisionID FROM hrtoffice WHERE OfficeID = ".$q;
		$result = mysqli_query($conn, $sql);
		$row = mysqli_fetch_array($result);

		if($row['ZoneID']==0 and $row['CircleID']==0 and $row['DivisionID']==0) {
			//selection is a zone, add/edit as circles
			$queryInsert = "INSERT INTO hrtoffice (OfficeName, ZoneID, CircleID, DivisionID, Phone, PhoneRes, Fax, OEmail)
							VALUES ('".fFormatString($_POST['txtOfficeName'])."', ".$q.", 0, 0,
							'".fFormatString($_POST['txtPhone'])."', '".fFormatString($_POST['txtPhoneRes'])."', '".fFormatString($_POST['txtFax'])."', '".fFormatString($_POST['txtEmail'])."')";
		}
		elseif($row['ZoneID']<>0) {
			//selection is a circle, add/edit as divisions
			$queryInsert = "INSERT INTO hrtoffice (OfficeName, ZoneID, CircleID, DivisionID, Phone, PhoneRes, Fax, OEmail)
							VALUES ('".fFormatString($_POST['txtOfficeName'])."', 0, ".$q.", 0,
							'".fFormatString($_POST['txtPhone'])."', '".fFormatString($_POST['txtPhoneRes'])."', '".fFormatString($_POST['txtFax'])."', '".fFormatString($_POST['txtEmail'])."')";
		}
		elseif($row['CircleID'] <> 0) {
			//selection is a division, add/edit as sub-divisions
			$queryInsert = "INSERT INTO hrtoffice (OfficeName, ZoneID, CircleID, DivisionID, Phone, PhoneRes, Fax, OEmail)
							VALUES ('".fFormatString($_POST['txtOfficeName'])."', 0, 0, ".$q.",
							'".fFormatString($_POST['txtPhone'])."', '".fFormatString($_POST['txtPhoneRes'])."', '".fFormatString($_POST['txtFax'])."', '".fFormatString($_POST['txtEmail'])."')";
		}
		elseif($row['DivisionID'] <> 0) {
			//selection is a Sub-division, add/edit as Section
			$queryInsert = "INSERT INTO hrtoffice (OfficeName, ZoneID, CircleID, DivisionID, SubDivisionID, Phone, PhoneRes, Fax, OEmail)
							VALUES ('".fFormatString($_POST['txtOfficeName'])."', 0, 0, 0, ".$q.",
							'".fFormatString($_POST['txtPhone'])."', '".fFormatString($_POST['txtPhoneRes'])."', '".fFormatString($_POST['txtFax'])."', '".fFormatString($_POST['txtEmail'])."')";
		}

		$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));  

		if($InsertIntoDatabase) 
			$msg = "Office Info. Saved Successfully. Close this window.";	
		else 
			$msg = "Error in saving information.";
	}	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Human Resource Management</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" type="text/css" href="common/hr.css" />

	<script language="javascript">
	function setfocus() {
		document.frmOffice.txtOfficeName.focus();
	}
	</script>
    
     <style type="text/css">
	input{ width:360px; }
	</style>
</head>

<?php  if(!isset($_POST['btnSave'])){ ?>
<body onLoad="setfocus();">
<form name="frmOffice" action="setOfficeAdd.php" method="post">
	<table align="center" cellpadding="4" cellspacing="0" border="0" style="width:600px; border-collapse:collapse" bordercolor="#CC0000">
		<tr  bgcolor="#CC0000">
			<td colspan="2"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="#FFFF99"><b>Add New Office Info.</b></font></td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"  width="150"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Office Name:</b></font>
			</td>
			<td>
			<input type="hidden" name="OfficeID" value="<?php echo $_REQUEST['oid'];?>" />
			<input type="text" name="txtOfficeName" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Phone (Office):</b></font>
			</td>
			<td>
			<input type="text" name="txtPhone" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Phone (Residence):</b></font>
			</td>
			<td>
			<input type="text" name="txtPhoneRes" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Fax Number:</b></font>
			</td>
			<td>
			<input type="text" name="txtFax" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Email:</b></font>
			</td>
			<td>
			<input type="text" name="txtEmail" />			
			</td>
		</tr>
		
		<tr>
			<td></td>
			<td align="left">
				<input type="submit" name="btnSave" value="Save" style="width:100px" />		
			</td>
		</tr>
		
	</table>
</form>
</body>
<?php }else{ ?>
<body onload="javascript:window.close();">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#CC0000"><td>
			<font style="font-family:Verdana;font-size:11px;" color="#FFFF99"><b><?php echo $msg; ?></b></font>
		</td></tr>
		<tr bgcolor="#FFFF99"><td align="center">
			<a href="javascript:window.close();" class="MenuLink">Close</a>
		</td></tr>
	</table>
</body>
<?php } ?>
</html>
