<?php
include("common/connection.php");
?>
<select name="designation" style="width:270px">
<option value="">Select Designation</option>
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation WHERE class='".$_GET['classid']."' ORDER BY OrderID ASC";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['designation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>





 