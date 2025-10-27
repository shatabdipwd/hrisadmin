<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management</title>

	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<link rel="stylesheet" type="text/css" href="common/calendar.css" />
    <script src="posting_selpost.js"></script>
	<script language="javascript">
	function setfocus() {
		document.frmGeneralInformation.txtGradationNo.focus();
	}

	function checkEmpty() {
		if(document.frmGeneralInformation.txtGradationNo.value == '')
		{
			alert('Type Gradation number...');
			document.frmGeneralInformation.txtGradationNo.focus();
			return false;
		}
		if(document.frmGeneralInformation.txtFullName.value == '')
		{
			alert('Type Full Name...');
			document.frmGeneralInformation.txtFullName.focus();
			return false;
		}
	}

	function checkEmptyGradation() {
		if(document.frmEmployeeSearch.txtSearchGradation.value == '')
		{
			alert('Type Gradation number...');
			document.frmEmployeeSearch.txtSearchGradation.focus();
			return false;
		}
	}
	

	function selRadio(i)
	{
		document.frmPublicationType.rdoChoice[i].checked=true;
	}
	
function loadcircle(zoneid)
{
	var xmlhttp;
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("circle").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","circle.php?zoneid="+zoneid,true);
xmlhttp.send();
}

function loaddivision(circleid)
{
	var xmlhttp;
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("division").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","division.php?circleid="+circleid,true);
xmlhttp.send();
} 




function loadsubdivision(divisionid)
{
	var xmlhttp;
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("subdivision").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","subdivision.php?divisionid="+divisionid,true);
xmlhttp.send();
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
<?php include_once("common/connection.php"); ?>
<?php
	$sqlGradationNo		= "SELECT GradationNo FROM hrpersonnel";
	$rsGradationNo		= mysqli_query($conn, $sqlGradationNo) or die("Invalid query: " . mysqli_error($conn));

	$arrayGradationNo	= "";
	if (mysqli_num_rows($rsGradationNo) >=0 ) {
		while($resultGradationNo	= mysqli_fetch_array($rsGradationNo)){
			$arrayGradationNo		= $arrayGradationNo."'".$resultGradationNo['GradationNo']."', ";
		}
	}
	else {
		$arrayGradationNo = "";
	}
?>
<body onLoad="setfocus();">
<?php
	/*echo "sessUserType: ".$_SESSION['sessUserType'];
	if($_SESSION['sessUserType'] == 4) {
		header('Location: index.php');
	}*/
?>
<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
<tr class="HeaderFooter"><td colspan="2"><?php include_once("common/header.php"); ?></td></tr>
<tr>
	<td valign="top" style="width:150px"><?php include_once("common/menu.php"); ?></td>
	<td valign="top" style="width:810px"><?php include_once("allInfoUpdateBody.php"); ?></td>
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