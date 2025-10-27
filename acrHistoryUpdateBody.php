<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: acrHistory.php');
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
	<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>ACR History:</td></tr>
	</table>
	</td></tr>


<?php include("setgradation.php");?>
<tr><td>&nbsp;</td></tr>
	
	<tr><td>
	<?php
		$iUpdateID				= $_REQUEST['updateid'];
		$_SESSION['UpdateID']	= $iUpdateID;

		$sqlACRHistoryUpd	= "SELECT * FROM hracrhistory WHERE ACRHistoryID=".$_SESSION['UpdateID'];
		$resultACRHistoryUpd	= mysqli_query($conn, $sqlACRHistoryUpd);
		$rsACRHistoryUpd = mysqli_fetch_array($resultACRHistoryUpd);
	?>

	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmACRHistory" action="acrHistoryBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmACRHistory" action="acrHistoryUpdateBodyAction.php" method="post" onsubmit="return checkEmpty();">
	<?php } ?>
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:400px; border-collapse:collapse">
		<tr bgcolor="#999999">
			<td style="width:200px" style="font-weight:bold" align="center">Years ACR not submitted:</td>
			<td style="width:80px" align="center"><input type="text" name="txtYearsACRNotSubmitted" maxlength="4" border="1" style="width:70px" value="<?php echo $rsACRHistoryUpd['YearACRNotSubmitted']; ?>" /></td>
			<td colspan="2">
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
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:400px; border-collapse:collapse">
	<?php
		$iCounter = 0;
		$sqlACRHistory		= "SELECT * FROM hracrhistory WHERE EmpID=".$_SESSION['sessEmpID']." ORDER BY ACRHistoryID ASC";
		$resultACRHistory	= mysqli_query($conn, $sqlACRHistory);

		while ($rsACRHistory = mysqli_fetch_array($resultACRHistory)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	?>
	<tr>
		<td style="width:200px">&nbsp;</td>
		<td align="center" style="width:80px"><?php echo $rsACRHistory['YearACRNotSubmitted']; ?></td>
		<td align="center" style="width:50px"><a href="acrHistoryUpdate.php?updateid=<?php echo $rsACRHistory['ACRHistoryID']; ?>" title="Edit this Record">Edit</a></td>
		<td align="center" style="width:50px"><a href="acrHistoryUpdateBodyAction.php?type=delete&updateid=<?php echo $rsACRHistory['ACRHistoryID']; ?>" title="Delete this Record">Delete</a></td>
	</tr>
	<?php } ?>
	</table>
	</td></tr>
	</form>
	<tr><td>&nbsp;</td></tr>
	<tr><td>&nbsp;</td></tr>
</table>