<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Human Resource Management</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<script src="setOffice_selOffice.js"></script>
	<script language="javascript">
	function showAddScreen(i) {
		window.open('setOfficeAdd.php?oid=' + i, 'OfficeAdd', 'resizable=0, width=620, height=250, scrollbars=no');
	}
	
	function showEditScreen(i) {
		window.open('setOfficeEdit.php?oid=' + i, 'OfficeEdit', 'resizable=0, width=620, height=250, scrollbars=no');
	}

	function setfocus() {
		document.frmPosting.cboZone.focus();
		document.frmPosting.cboZone[0].selected = true;
	}
	</script>
    
<script language="javascript">
function confirmDelete() {
return confirm("Are you sure you want to delete this office?");	
}
</script>
</head>

<body onLoad="setfocus();">
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("setOfficeBody.php"); ?></td>
</tr>
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/footer.php"); ?></td></tr>
</table>
</body>
</html>