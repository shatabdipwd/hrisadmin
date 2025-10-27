<?php
session_start();
	ob_start();
	//session_cache_expire (30);
	include_once("connection.php");
	//$_SESSION['sessUserName']='admin';
	//$_SESSION['sessUserType']=1;
	if (isset($_SESSION['sessUserName'])=="" && basename($_SERVER['PHP_SELF'])!='index.php' )
	{
	echo "<script>location.replace('index.php');</script>";
	exit();
	}
?>

<link rel="stylesheet" type="text/css" href="common/custom.css" />

<script language="javascript">
function showSearch() {
	window.open('usersearch.php', 'UserSRC', 'resizable=0, width=420, height=300, scrollbars=yes');
}

function shiftMenu() {
	"<?php if($_REQUEST['m'] != "") $_SESSION['TopMenu'] = $_REQUEST['m']; ?>";
	return true;
}
</script>

<table width="100%" align="center" cellpadding="0" cellspacing="0" border="0" >
<tr height="100">
	<td align="center" valign="middle" style="background-image:url('images/banner1.jpg');">
		<div class="header">
<div class="header_left"></div>
<?php if(isset($_SESSION['sessUserName'])) { ?>
<div class="header_right" style="color:#fff; font-weight:bold; margin-right:20px;"> <?php echo ucfirst($_SESSION['sessUserName']);?> <br />
<span style="font-weight:normal;"> User Type: 
<?php 
if($_SESSION['sessUserType']==1)
			echo "Administrator";
		if($_SESSION['sessUserType']==2)
			echo "Class 1";
		if($_SESSION['sessUserType']==3)
			echo "Class 2";
		if($_SESSION['sessUserType']==4)
			echo "Officer";
			if($_SESSION['sessUserType']==5)
			echo "Office Admin";
			if($_SESSION['sessUserType']==6)
			echo "Personal";
			if($_SESSION['sessUserType']==7)
			echo "Co-ordination";
			if($_SESSION['sessUserType']==8)
			echo "Report Viewer";
            ?>
            </span>
<br />
<?php if($_SESSION['OfficeName']) { ?><span style="font-weight:normal;"><?php echo ucfirst($_SESSION['OfficeName']);?></span> <br />  <?php } ?>
<a href="logoutAction.php">Logout</a><br />
</div>
<?php } ?>
</div>


	</td>
	
</tr>
</table>
