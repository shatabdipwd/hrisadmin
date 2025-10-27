<?php
include("common/connection.php");
?>

<select name="circle" id="circle" style="width:270px"  onchange="loaddivision(this.value)" onfocus="selRadio(2);">
<option value="">Select Circle Office</option>
				<?php
					$sqlCircle= "SELECT db_hr.hrtoffice.OfficeID, db_hr.hrtoffice.OfficeName
						FROM db_hr.hrtoffice
						WHERE
						db_hr.hrtoffice.ZoneID NOT IN (0, 165)
						AND
						db_hr.hrtoffice.IsShow = 1
						AND
						db_hr.hrtoffice.OfficeID NOT IN (542, 598, 577, 10, 576, 39, 40, 41, 172, 173, 174, 175, 475)
						AND
						hrtoffice.ZoneID='".$_GET['zoneid']."'
						ORDER BY db_hr.hrtoffice.OfficeName ASC";
					$resultCircle	= mysqli_query($conn, $sqlCircle);
	
					while ($rsCircle = mysqli_fetch_array($resultCircle)) { ?>
					<option value="<?php echo $rsCircle['OfficeID']; ?>" <?php if($_POST['circle']==$rsCircle['OfficeID']) echo "selected";?>><?php echo $rsCircle['OfficeName']; ?></option>
				<?php } ?>
				</select>





 