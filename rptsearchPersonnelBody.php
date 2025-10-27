<?php
	if($_POST['btnSearch'] != "") {
		$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo='".fFormatString($_POST['txtSearchGradation'])."'";
		$resultSearch = mysqli_query($conn, $sqlSearch);

		if(mysqli_num_rows($resultSearch) > 0) {
			$rsSearch = mysqli_fetch_array($resultSearch);
			$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
			$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
			$_SESSION['sessFullName'] = $rsSearch['FullName'];
		} else {
			$_SESSION['sessEmpID'] = NULL;
			$_SESSION['sessGradationNo'] = NULL;
			$_SESSION['sessFullName'] = NULL;
		}
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Personnel Data Sheet:</td></tr>
	</table>
</td></tr>

<tr><td>
	<form name="frmEmployeeSearch" action="rptsearchPersonnel.php" method="post" onSubmit="return checkEmptyGradation();">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
	<?php if($_SESSION['sessGradationNo'] != "") { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>

		<tr bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<tr bgcolor="#FFFF99">
			<td align="center">
			<b>Enter Gradation No.:</b>
			<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="<?php echo $_SESSION['sessGradationNo']; ?>" />&nbsp;
			<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
			<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
			</td>
		</tr>
		
		<tr bgcolor="#FFFF99"><td align="center">
			<a href="rptPDS.php?rptid=<?php echo $_SESSION['sessEmpID']; ?>" class="MenuLink" title="Show PDS" target="_blank"><b>Show PDS of <?php echo $_SESSION['sessFullName']; ?></b></a>
		</td></tr>
	<?php } else { ?>
	<tr bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>

	<tr  bgcolor="#FFFF99">
		<td align="center">
		<b>Enter Gradation No.:</b>
		<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="" />&nbsp;
		<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
		<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
		</td>
	</tr>
	<?php } ?>
	</table>
	</form>
</td></tr>
<tr><td>&nbsp;</td></tr>
</table>
