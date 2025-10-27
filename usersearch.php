<html>
<head>
	<title>PWD HRIS - Search Employee</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" type="text/css" href="common/hr.css" />

	<script type="text/javascript">
	function setFocus() {
		frmUserSearch.txtSearch.focus();
	}

	function checkEmpty(){
		if(frmUserSearch.txtSearch.value==''){
			alert('Please enter some text.');
			return 	false;
		}			
		else {
			listEmp(frmUserSearch.txtSearch.value);				
		}
	}

	var xmlHttp

	function listEmp(str) { 
		xmlHttp = GetXmlHttpObject()
		if (xmlHttp == null) {
			alert ("Browser does not support HTTP Request")
			return
		}
		var url="usersearchlst.php"
		url=url+"?q="+str
		url=url+"&sid="+Math.random()
		xmlHttp.onreadystatechange=stateChanged 
		xmlHttp.open("GET", url, true)
		xmlHttp.send(null)
	}

	function stateChanged() { 
		if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete") { 
			document.getElementById("placeHolder").innerHTML=xmlHttp.responseText 
		}
	}

	function GetXmlHttpObject() {
		var xmlHttp=null;
		try {
			// Firefox, Opera 8.0+, Safari
			xmlHttp=new XMLHttpRequest();
		}
		catch (e)
		{
			//Internet Explorer
			try {
				xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
			}
			catch (e) {
				xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
			}
		}
		return xmlHttp;
	}
	</script>
</head>

<body onLoad="setFocus();">
<form name="frmUserSearch" method="get">
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:400px; border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#CC0000" height="20">
			<td><font style="font-family:Verdana; font-size:11px; color:#FFFF99; font-weight:bold">
			Search by Part Name:
			</font></td>
		</tr>

		<tr  bgcolor="#FFFF99" height="35"><td align="center" valign="middle">
			<font style="font-family:Verdana; font-size:11px; color:#CC0000; font-weight:bold">Enter Partial Name:</font>
			<input type="text" name="txtSearch" />
			<input type="button" name="btnSearch" value=" Go " onClick="return checkEmpty();" />
		</td></tr>

		<tr><td>
			<!-- place holder for post combo -->
			<div id="placeHolder"></div>
		</td></tr>
	</table>
</form>
</body>
</html>