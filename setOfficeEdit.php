  <?php
if(isset($_POST['btnSave'])){		
	//adding connection parameters
	include_once("common/connection.php");

	$OID = $_POST['OfficeID'];

	$sql = "UPDATE hrtoffice SET 
				OfficeName='".fFormatString($_POST['txtOfficeName'])."', 
				OfficeNameBn='".$_POST['txtOfficeNameBn']."',
				Phone='".fFormatString($_POST['txtPhone'])."',
				PhoneRes='".fFormatString($_POST['txtPhoneRes'])."', 
				Fax='".fFormatString($_POST['txtFax'])."', 
				OEmail='".fFormatString($_POST['txtEmail'])."' 
			WHERE OfficeID=".$OID;
			
			
			
	//executing update query
	$UpdateDatabase	= mysqli_query($conn, $sql) or die(mysqli_error($conn));
	
	//storing message
	if($UpdateDatabase)
		$msg = "Office Info. updated successfully. Close this window.";	
	else
		$msg = "Error in saving Office Info.";	

} // if save button is clicked

else {
	//adding connection parameters
	include_once("common/connection.php");

	//display edit value
	$OID = $_REQUEST['oid'];

	$sql= "SELECT OfficeID, OfficeName, OfficeNameBn, Phone, PhoneRes, Fax, OEmail FROM hrtoffice WHERE OfficeID = ".$OID;
	$result = mysqli_query($conn, $sql);
	$row = mysqli_fetch_array($result);
} //else
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Edit Office Info.</title>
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
<form name="frmOffice" action="setOfficeEdit.php" method="post">
	<table align="center" cellpadding="4" cellspacing="0" border="0" style="width:600px; border-collapse:collapse" bordercolor="#CC0000">
		<tr  bgcolor="#CC0000">
			<td colspan="2"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="#FFFF99"><b>Add New Office Info.</b></font></td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle" width="150"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Office Name:</b></font>
			</td>
			<td>
			<input type="hidden" name="OfficeID" value="<?php echo $row['OfficeID']; ?>" />
			<input type="text" name="txtOfficeName" value="<?php echo $row['OfficeName']; ?>" />			
			</td>
		</tr>
		
        <tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Office Name Bangla:</b></font>
			</td>
			<td>
			<input type="text" name="txtOfficeNameBn" value="<?php echo $row['OfficeNameBn']; ?>" />			
			</td>
		</tr>
        
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Phone 1:</b></font>
			</td>
			<td>
			<input type="text" name="txtPhone" value="<?php echo $row['Phone']; ?>" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Phone 2:</b></font>
			</td>
			<td>
			<input type="text" name="txtPhoneRes" value="<?php echo $row['PhoneRes']; ?>" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Fax Number:</b></font>
			</td>
			<td>
			<input type="text" name="txtFax" value="<?php echo $row['Fax']; ?>" />			
			</td>
		</tr>
		
		<tr  bgcolor="#FFFF99">			
			<td align="left" valign="middle"><font style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px;" color="CC0000"><b>Email:</b></font>
			</td>
			<td>
			<input type="text" name="txtEmail" value="<?php echo $row['OEmail']; ?>" />			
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
<?php 
}
else
{ ?>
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