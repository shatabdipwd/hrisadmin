<?php
include("common/connection.php");
?>
<select name="division" style="width:270px" onfocus="selRadio(3);">
<option value="">Select Division Office</option>
				<?php
		$sqlDivision	= "SELECT db_hr.hrtoffice.OfficeID, db_hr.hrtoffice.OfficeName 
		FROM db_hr.hrtoffice 
		WHERE db_hr.hrtoffice.CircleID!=0 
		AND db_hr.hrtoffice.IsShow = 1 
		AND db_hr.hrtoffice.CircleID NOT IN (0, 166, 168, 475)
		AND hrtoffice.CircleID='".$_GET['circleid']."'
		ORDER BY db_hr.hrtoffice.OfficeName ASC";
					$resultDivision	= mysqli_query($conn, $sqlDivision);
	
					while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['division']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
				<?php } ?>
				</select>





 