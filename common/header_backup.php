<?php
	ob_start();
	session_start();
	session_cache_expire (30);
	include_once("common/connection.php");
?>

<script language="javascript">
function showSearch() {
	window.open('usersearch.php', 'UserSRC', 'resizable=0, width=420, height=300, scrollbars=yes');
}

function shiftMenu() {
	"<?php if($_REQUEST['m'] != "") $_SESSION['TopMenu'] = $_REQUEST['m']; ?>";
	return true;
}
</script>

<table width="100%" align="center" cellpadding="0" cellspacing="0" border="0" bgcolor="#1b7106">
<tr height="110">
	<td width="110" align="center" valign="middle">
		<img src="images/bdgovlogo.gif" height="100" width="100" alt="Govt. of the People's Republic of Bangladesh" />
	</td>
	<td align="center" valign="middle">
		<h1 class="HeaderApplicationMain">PWD - Human Resource Information System</h1>
	</td>
</tr>
</table>

<table width="100%" align="center" cellpadding="3" cellspacing="0" border="0">
<tr>
	<td align="center" width="25%" bgcolor="#CCCCCC">
	<?php	
	if (isset($_SESSION['sessUserName'])) echo '<b>User: <font color="#CC0000">'.ucfirst($_SESSION['sessUserName']).'</b></font>';
	else echo '<a href="index.php" class="HeaderMenu">SIGN IN</a>';
	?>
	</td>
	<td align="center" width="25%" bgcolor="#999999">
	<?php
	if(isset($_SESSION['sessUserName'])) {
		echo '<b>Group: <font color="#CC0000">';

		if($_SESSION['sessUserType']==1)
			echo "Administrator";
		if($_SESSION['sessUserType']==2)
			echo "Class 1";
		if($_SESSION['sessUserType']==3)
			echo "Class 2";
		if($_SESSION['sessUserType']==4)
			echo "Officer";
		
		echo "<b></font>";
	}// if
	else
		//echo "&nbsp;";
		header('Location: index.php');
	?>
	</td>
	<td align="center" width="25%" bgcolor="#666666"><a href="home.php" class="HeaderMenu">HOME</a></td>
	<td align="center" width="25%" bgcolor="#333333"><a href="logoutAction.php" class="HeaderMenu">SIGN OUT</a></td>
</tr>
</table>
