<?php if($_SESSION['sessUserType'] !=5) { ?>
<tr><td>
	<form name="frmEmployeeSearch" action="generalInfo.php" method="post" onSubmit="return checkEmptyGradation();">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>

		<tr  bgcolor="#FFFF99">
			<td align="center">
			<b>Enter Gradation No.:</b>
			<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="" />&nbsp;
			<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
			<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
			</td>
		</tr>
	</table>
	</form>
</td></tr>
<?php } else { ?>

<tr><td>
	
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#CC0000"><td align="center"><font color="#FFFF99"><b>Please select an employee first</b></font></td></tr>

		
	</table>
	
</td></tr>


<?php } ?>