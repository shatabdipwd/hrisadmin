<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: language.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Language Information:</td></tr>
	</table>
</td></tr>

<?php include("setgradation.php");?>


<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlLanguageUpd	= "SELECT * FROM hrlanguage WHERE EmpLanguageID=".$_SESSION['UpdateID'];
	$resultLanguageUpd	= mysqli_query($conn, $sqlLanguageUpd);
	$rsLanguageUpd = mysqli_fetch_array($resultLanguageUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmLanguage" action="languageBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmLanguage" action="languageUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:500px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:200px">Language</td>
			<td align="center" style="width:41px">Read</td>
			<td align="center" style="width:41px">Write</td>
			<td align="center" style="width:41px">Speak</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>
				<select name="cboLanguage" style="width:145px">
				<?php
					$sqlLanguageList	= "SELECT * FROM hrtlanguage";
					$resultLanguageList	= mysqli_query($conn, $sqlLanguageList);

					while ($rsLanguageList = mysqli_fetch_array($resultLanguageList)) { ?>
					<option value="<?php echo $rsLanguageList['LanguageID']; ?>" <?php if($rsLanguageUpd['LanguageID'] == $rsLanguageList['LanguageID']) echo "selected" ?> ><?php echo $rsLanguageList['LanguageName']; ?></option>
				<?php } ?>
				</select>
			</td>
			<td align="center"><input type="checkbox" name="chkRead" <?php if($rsLanguageUpd['LRead'] == 1) echo "checked" ?> /></td>
			<td align="center"><input type="checkbox" name="chkWrite" <?php if($rsLanguageUpd['LWrite'] == 1) echo "checked" ?> /></td>
			<td align="center"><input type="checkbox" name="chkSpeak" <?php if($rsLanguageUpd['LSpeak'] == 1) echo "checked" ?> /></td>
			<td align="center">
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:100px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:100px" />
			<?php } ?>
			</td>
		</tr>
	</table>
</td></tr>

<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:500px; border-collapse:collapse">
	<?php
			$sqlLanguage = "SELECT
				hrlanguage.EmpLanguageID AS EmpLanguageID,
				hrtlanguage.LanguageName,
				hrlanguage.LRead,
				hrlanguage.LWrite,
				hrlanguage.LSpeak
			FROM
				hrtlanguage
				Inner Join hrlanguage ON hrlanguage.LanguageID = hrtlanguage.LanguageID
			WHERE
				EmpID=".$_SESSION['sessEmpID']."
			ORDER BY
				EmpLanguageID ASC";

		//$sqlLanguage	= "SELECT * FROM hrlanguage WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY EmpLanguageID ASC";
		$resultLanguage	= mysqli_query($conn, $sqlLanguage);
	
		while ($rsLanguage = mysqli_fetch_array($resultLanguage)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:200px"><?php echo $rsLanguage['LanguageName']; ?></td>
			<td align="center" style="width:41px"><?php if($rsLanguage['LRead'] == 1) {echo "Yes";} else {echo "No";} ?></td>
			<td align="center" style="width:41px"><?php if($rsLanguage['LWrite'] == 1) {echo "Yes";} else {echo "No";} ?></td>
			<td align="center" style="width:41px"><?php if($rsLanguage['LSpeak'] == 1) {echo "Yes";} else {echo "No";} ?></td>
			<td align="center"><a href="languageUpdate.php?updateid=<?php echo $rsLanguage['EmpLanguageID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
	</table>
	</td></tr>
	</form>
</table>