<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'hris'; 

/*$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'mudp';
*/


// Create connection
$dblink = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$dblink) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character set to UTF-8
if (!mysqli_set_charset($dblink, 'utf8')) {
    die("Error loading character set utf8: " . mysqli_error($dblink));
}

// Set collation (optional, often handled by database settings)
if (!mysqli_query($dblink, "SET SESSION collation_connection = 'utf8_general_ci'")) {
    die("Error setting collation: " . mysqli_error($dblink));
}


//** funcion to format string **/
		function fFormatString($str)
		{
			if(strstr($str, '\''))
				$changeQoute = trim(str_replace("\'", "''", $str ));
			else if(strstr($str, "'"))
				$changeQoute = trim(str_replace("'", "''", $str ));
			else
				$changeQoute=$str;
			return $changeQoute;
		}
		
		
?>