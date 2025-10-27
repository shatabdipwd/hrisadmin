<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: spouse.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Spouse Information:</td></tr>
	</table>
</td></tr>

<?php include("setgradation.php");?>

<tr><td>
	<?php
	if(isset($_REQUEST['updateid'])) {
		$iUpdateID = $_REQUEST['updateid'];
	} else {
		$iUpdateID = $_SESSION['sessEmpID'];
	}
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlSpouseUpd		= "SELECT * FROM hrspouse WHERE EmpID=".$_SESSION['sessEmpID'];
	$resultSpouseUpd	= mysqli_query($conn, $sqlSpouseUpd);
	$rsSpouseUpd		= mysqli_fetch_array($resultSpouseUpd);
	?>
	<form name="frmSpouse" action="spouseUpdateBodyAction.php" method="post" onSubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr>
			<td>Spouse Name:</td>
			<td><input type="text" name="txtSpouseName" maxlength="250" border="1" style="width:245px" value="<?php echo $rsSpouseUpd['SpouseName']; ?>" /></td>
			<td>Home District:</td>
			<td>
				<select name="cboDistrict" style="width:250px">
				<?php
					$sqlDistrict	= "SELECT * FROM hrtdistrict";
					$resultDistrict	= mysqli_query($conn, $sqlDistrict);
	
					while ($rsDistrict = mysqli_fetch_array($resultDistrict)) { ?>
					<option value="<?php echo $rsDistrict['DistrictID']; ?>" <?php if($rsSpouseUpd['DistrictID'] == $rsDistrict['DistrictID']) echo "selected" ?> ><?php echo $rsDistrict['DistrictName']; ?></option>
				<?php }; ?>
				</select>
			</td>
		</tr>
		<tr>
			<td>Profession:</td>
			<td><input type="text" name="txtProfession" maxlength="250" border="1" style="width:245px" value="<?php echo $rsSpouseUpd['Profession']; ?>" /></td>
			<td>Designation:</td>
			<td><input type="text" name="txtDesignation" maxlength="250" border="1" style="width:245px" value="<?php echo $rsSpouseUpd['Designation']; ?>" /></td>
		</tr>
		<tr>
			<td>Organization:</td>
			<td><input type="text" name="txtOrganization" maxlength="250" border="1" style="width:245px" value="<?php echo $rsSpouseUpd['Organization']; ?>" /></td>
			<td>Location:</td>
			<td><input type="text" name="txtLocation" maxlength="250" border="1" style="width:245px" value="<?php echo $rsSpouseUpd['Location']; ?>" /></td>
		</tr>
		<tr>
			<td valign="top">Remarks:</td>
			<td colspan="3"><input type="text" name="txtRemarks" maxlength="1000" border="1" style="width:645px" value="<?php echo $rsSpouseUpd['Remarks']; ?>" /></td>
		</tr>
		<tr><td colspan="4" align="center">
			<input type="submit" name="btnUpdate" value="Update" style="width:100px" />
			<input type="reset" name="btnReset" value="Cancel" style="width:100px" />
		</td></tr>
	</table>
	</form>
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>