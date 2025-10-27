<?php	include_once("common/header.php");

	if(($_POST['txtDateFrom'] == "") || ($_POST['txtDateFrom'] == "--")) {
		$strDateFrom = "0000-00-00";
	}
	else {
		$strDateFrom	= $_POST['txtDateFrom'];

		$strDate	= substr($strDateFrom, 0, 2);
		$strMonth	= substr($strDateFrom, 3, 2);
		$strYear	= substr($strDateFrom, 6,4);
		$strDateFrom = $strYear."-".$strMonth."-".$strDate;
	}

	if(($_POST['txtDateTo'] == "") || ($_POST['txtDateTo'] == "--")) {
		$strDateTo = "0000-00-00";
	}
	else {
		$strDateTo	= $_POST['txtDateTo'];

		$strDate	= substr($strDateTo, 0, 2);
		$strMonth	= substr($strDateTo, 3, 2);
		$strYear	= substr($strDateTo, 6,4);
		$strDateTo = $strYear."-".$strMonth."-".$strDate;
	}


	$strNameOfEmployee	= fFormatString($_POST['txtNameOfEmployee']);
	$strEmployerAddress	= fFormatString($_POST['txtEmployerAddress']);
	$strTypeOfService	= fFormatString($_POST['txtTypeOfService']);
	$strPosition		= fFormatString($_POST['txtPosition']);


	$queryInsert = "INSERT INTO hrotherservices (
						EmpID, NameOfEmployee, EmployerAddress,
						TypeOfService, Position, FromDate,
						ToDate)
					VALUES (".$_SESSION['sessEmpID'].", '".$strNameOfEmployee."', '".$strEmployerAddress."', 
							'".$strTypeOfService."', '".$strPosition."', '".$strDateFrom."', 
							'".$strDateTo."')";


	//echo $queryInsert."<br />";
	$InsertIntoDatabase	= mysqli_query($conn, $queryInsert) or die(mysqli_error($conn));


	if($InsertIntoDatabase){
		mysqli_close($conn);
		//echo "Inserted into the list successfully.<br /><br />";
		header('Location: otherServices.php');
	} else {
		echo mysqli_error($conn);
		echo "<font color='#FF0000'>Error :: Your information was not inserted into the list.<br />";
		echo "Please ask your web master for help.<br />";
	}
?>