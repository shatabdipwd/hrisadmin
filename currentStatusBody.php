<?php
	if($_POST['btnSearch'] != "") {
		if($_SESSION['sessUserType'] == 1) {
			$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo='".fFormatString($_POST['txtSearchGradation'])."'";
		} else {
			$sqlSearch = "SELECT
					hrpersonnel.EmpID,
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrofficial.ClassID
				FROM
					hrpersonnel
				Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
				WHERE
					hrpersonnel.GradationNo = '".fFormatString($_POST['txtSearchGradation']) ."' AND hrofficial.ClassID = " . $_SESSION['sessUserType'];
		}
		$resultSearch = mysqli_query($conn, $sqlSearch);

		if(mysqli_num_rows($resultSearch) > 0) {
			$rsSearch = mysqli_fetch_array($resultSearch);
			$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
			$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
			$_SESSION['sessFullName'] = $rsSearch['FullName'];
			check_editing_access($rsSearch['ClassID']);
		} else {
			$_SESSION['sessEmpID'] = NULL;
			$_SESSION['sessGradationNo'] = NULL;
			$_SESSION['sessFullName'] = NULL;
		}
	}

	if($_SESSION['sessEmpID'] != NULL) {
		$sql	= "SELECT OfficialID FROM hrofficial WHERE EmpID=".$_SESSION['sessEmpID'];
		$result	= mysqli_query($conn, $sql);
		$num_rows = mysqli_num_rows($result);

		if($num_rows > 0){
			$rsCurrStatusUpd	= mysqli_fetch_array($result);
			$strUpdateAddress	= "currentStatusUpdate.php?updateid=".$rsCurrStatusUpd['OfficialID'];
			header('Location: '.$strUpdateAddress);
		}
	}
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Current Job Status:</td></tr>
	</table>
</td></tr>

<?php include("setgradationempty.php"); ?>



</table>
