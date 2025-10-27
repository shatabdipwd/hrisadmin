        <?php if($_SESSION['sessUserType'] ==6) { ?>
<tr><td>
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td align="center"><font color="#FFFF99"><b>Please Select An Employee First</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> </font></td>
		</tr>
		<?php } ?> </table></td></tr> <?php } else {?>
		
		
		<?php if($_SESSION['sessUserType'] !=5 ) { ?>
<tr><td>
	<form name="frmEmployeeSearch" action="generalInfo.php" method="post" onSubmit="return checkEmptyGradation();">
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td><font color="#FFFF99"><b>Search by Gradation No.:</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> (Gradation No. <b><?php echo $_SESSION['sessGradationNo']; ?></b>)</font></td>
		</tr>
		<?php } ?>

		<tr bgcolor="#FFFF99">
			<td align="center">
			<b>Enter Gradation No.:</b>
			<input type="text" name="txtSearchGradation" size="15" maxlength="16" value="<?php echo $_SESSION['sessGradationNo']; ?>" />&nbsp;
			<input type="submit" name="btnSearch" value=" Go " />&nbsp;&nbsp;
			<a href="javascript: showSearch();"><img src="images/search.gif" alt="Search Employee" border="0" /></a>
			</td>
		</tr>
	</table>
	</form>
</td></tr>
<tr><td>&nbsp;</td></tr>
<?php }   else { ?>
<tr><td>
	<table align="center" cellpadding="4" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<?php if(!isset($_SESSION['sessGradationNo'])) { ?>
		<tr  bgcolor="#CC0000"><td align="center"><font color="#FFFF99"><b>Please Select An Employee First</b></font></td></tr>
		<?php } else { ?>
		<tr  bgcolor="#FFFF99">
			<td align="center"><font color="#CC0000"><b><?php echo $_SESSION['sessFullName']; ?></b> </font></td>
		</tr>
		<?php } ?> </table></td></tr> <?php } }?>
		
        
