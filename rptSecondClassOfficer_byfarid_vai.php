<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Human Resource Management :: Reports</title>
	<link rel="stylesheet" type="text/css" href="common/hr.css" />
	<link rel="stylesheet" type="text/css" href="common/custom.css" />
</head>

<?php include_once("common/connection.php"); 
?>

<body>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:960px">
		<tr>
			<td valign="top" style="width:150px"> </td>
			<td valign="top" style="width:810px">


				<div class="mainblock">
					<table align="center" style="width:810px; border-collapse:collapse;">
						<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
							<td style="width:20px">Sl.</td>
							<td style="width:40px">Grad No.</td>
							<td style="width:100px">Image</td>
							<td style="width:150px">Full Name</td>
							<td style="width:150px">Designation</td>
							<td style="width:170px">Posting</td>
						</tr>

						<?php

						if (isset($_GET['ce'])) {
							$ce = $_GET['ce'];
						} else {
							$ce = 1;
						}

						$sqlVacantSince = 	"SELECT
							hrpersonnel.EmpID,
							hrpersonnel.GradationNo,
							hrpersonnel.FullName,
							hrpersonnel.ImagePath,
							hrtdesignation.DesignationName,
							hrtoffice.OfficeName,
							hrtpost.PostID
						FROM
							hrpersonnel   
							INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
							LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
							LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
							LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
						WHERE hrofficial.JobStatusID=1 AND hrofficial.ClassID=3 
						AND ce='" . $ce . "'
						AND hrpersonnel.OrderID!=0
						ORDER BY hrpersonnel.OrderID ASC;";

						$resultVacantSince	= mysqli_query($conn, $sqlVacantSince) or die(mysqli_error());
						$mainArray = mysqli_fetch_all($resultVacantSince, MYSQLI_ASSOC);
						$posts = array_column(array_filter($mainArray, function ($x) {return ($x['PostID'] > 0);}), 'PostID');

						$addCharge = "select PostID from hrposting 
						WHERE  LastPay=3  and ToDate='0000-00-00'
						and PostID in (" . implode(",", $posts) . " ) ";

						$resultAddCharge	= mysqli_query($conn, $addCharge);

						$addArray = mysqli_fetch_all($resultAddCharge, MYSQLI_ASSOC);
						$addPosts = array_column($addArray, 'PostID');

						$i = 0;
						foreach ($mainArray as $rsVacantSince) {
							$i++;
						?>
							<tr>
								<td><?php echo $i; ?></td>
								<td><?php echo $rsVacantSince['GradationNo']; ?></td>
								<td><?php if ($rsVacantSince['ImagePath'] == "") { ?>
										<img src="images/PP/PP.gif" width="50px" height="75px" border="1px" title="Photograph" />
									<?php } else { ?>
										<img src="images/PP/<?php echo $rsVacantSince['ImagePath']; ?>" width="50px" border="1px" title="Photograph" />
									<?php } ?>
								</td>
								<td><a href="rptPDS.php?rptid=<?php echo $rsVacantSince['EmpID']; ?>" target="_blank"><?php echo $rsVacantSince['FullName']; ?></a></td>
								<td><?php echo $rsVacantSince['DesignationName']; ?>
									<?php if (in_array($rsVacantSince['PostID'], $addPosts)) {
										echo '(Additional charge)';
									}  ?>
								</td>
								<td><?php echo $rsVacantSince['OfficeName']  ?>
								</td>
							</tr>
						<?php 	}
						echo "<tr><td colspan='5' align='center'><b>Total " . $i . " officers listed</b></td></tr>";
						?>
					</table>
				</div>

			</td>
		</tr>

	</table>
</body>

</html>