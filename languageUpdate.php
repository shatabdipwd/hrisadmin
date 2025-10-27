<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<script language="javascript">
	function setfocus() {
		document.frmLanguage.cboLanguage.focus();
	}

	function checkEmpty() {
		if(document.frmLanguage.cboLanguage.value == '')
		{
			alert('Type Language Name...');
			document.frmLanguage.cboLanguage.focus();
			return false;
		}
	}
	</script>
</head>

<body onLoad="setfocus();">
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("languageUpdateBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>

<?php if(isset($_REQUEST['status'])) { ?>
	<script language="javascript" type="text/javascript">
		alert("Information updated successfully.");
	</script>
<?php } ?>