<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<link rel="stylesheet" type="text/css" href="common/calendar.css" />
	<script language="javascript">
	function setfocus() {
		document.frmLeave.cboLeaveType.focus();
	}

	function checkEmpty() {
		if(document.frmLeave.cboLeaveType.value == '')
		{
			alert('Choose Leave Type...');
			document.frmLeave.cboLeaveType.focus();
			return false;
		}
		if(document.frmLeave.txtDateFrom.value == '')
		{
			alert('Type "From"...');
			document.frmLeave.txtDateFrom.focus();
			return false;
		}
		if(document.frmLeave.txtDateTo.value == '')
		{
			alert('Type "To"...');
			document.frmLeave.txtDateTo.focus();
			return false;
		}
	}
	</script>


	<script type="text/javascript" src="common/calendar_date_picker.js"></script>
	<script type="text/javascript">
		var cdp1 = new CalendarDatePicker();
		var props = {
			debug :			true,
			/*excludeDays :		[6,0,1],
			excludeDates :		['20081225','20081226','20091225','20091226'],
			minimumFutureDate :	5,*/
			formatDate :		'%d-%m-%y'
		};
	</script>
</head>

<body onLoad="setfocus();">
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("leaveUpdateBody.php"); ?></td>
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