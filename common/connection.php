<?php 
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'hris';
	$conn = mysqli_connect($host, $user, $pass, $db)
	or
	die("Can't connect to database");
	mysqli_query($conn,'SET CHARACTER SET utf8');
mysqli_query($conn,"SET SESSION collation_connection ='utf8_general_ci'") or die (mysql_error());


function fFormatString( $str ) {
		$changeQoute = trim(str_replace("'", "''", $str ));
		return $changeQoute;
	}

	function fRestrictEdit() {
	//If the logged user is and OFFICER
		if($_SESSION['sessUserType']==4) {
			header("Location: index.php?err=You are not an authorized user.");
		}
	}

	//Rewritten by Chinmoy on 11-03-2010
	function check_editing_access($ClassID) {
		fRestrictEdit();
		if (($ClassID==0 or $ClassID==2) and ($_SESSION['sessUserType']==1 or $_SESSION['sessUserType']==2)) {
			//allow editing class 1 officers
		} 
		else if (($ClassID==0 or $ClassID==3) and ($_SESSION['sessUserType']==1 or $_SESSION['sessUserType']==3)) {	
			//allow editing class 2 officers
		} 
		else {
			header("Location: index.php?err=You are not an authorized user.");
		}
		
	}
	
//**  Returns dd-mm-yy from yyyy-mm-dd **//
	function DateDisplay( $str )
	{
		$lstdate=split("-",$str);
		$yy=$lstdate[0];
		$mm=$lstdate[1];
		$dd=$lstdate[2];
		$str_date=	$dd."-".$mm."-".$yy;		
					
		return $str_date;
	}
	
//** Returns yyyy-mm-dd from dd-mm-yy **//
	function DateEntry( $str )
	{
		$lstdate=split("-",$str);
		$dd=$lstdate[0];
		$mm=$lstdate[1];
		$yy=$lstdate[2];
		$str_date=	$yy."-".$mm."-".$dd;	
					
		return $str_date;
	}
?>