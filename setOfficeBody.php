<link href="jquery_tree_js/style.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" href="jquery_tree_js1/jquery.treeview.css" />
	<script type="text/javascript" src="jquery_tree_js1/jquery.min.js"></script>
	<script src="jquery_tree_js1/jquery.cookie.js" type="text/javascript"></script>
	<script src="jquery_tree_js1/jquery.treeview.js" type="text/javascript"></script>
	<script type="text/javascript" src="jquery_tree_js1/demo.js"></script>
    
<table align="center">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px;">
		<tr class="pageHeading"><td>Create and Edit Office Info.:</td></tr>
	</table>
</td></tr>
<!-- End of Page Caption -->
<!-- Data Editing Form -->
<tr><td>
	<form name="frmPosting" action="postingBodyInsertAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#999999">
		<tr bgcolor="#999999">
			<td style="width:400px"><b>Select an Office:</b></td>
			<td><b>List of Sub-Offices:</b></td>
		</tr>
		<!-- Select Offices START -->
		<tr>
        
        <td valign="top" style="border-right:1px solid #999999;"?>
				<div id="sidetree" style="width:330px;">
    <ul id="tree">
    <?php
	$query="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.ZoneID = 0 AND hrtoffice.CircleID = 0 AND hrtoffice.DivisionID = 0 AND hrtoffice.SubDivisionID = 0";
	$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
	while($row=mysqli_fetch_array($result)) {	?>
     <li ><a class="nav1" onClick="listPosts(<?php echo $row['OfficeID'];?>)"><strong><?php echo $row['OfficeName'];?></strong></a>
    
	<?php $query_circle="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.ZoneID ='".$row['OfficeID']."'";
	$result_circle=mysqli_query($conn, $query_circle) or die(mysqli_error($conn));
	if(mysqli_num_rows($result_circle)>0) { echo "<ul>";
	while($row_circle=mysqli_fetch_array($result_circle)) { ?>
     <li><a class="nav1" onClick="listPosts(<?php echo $row_circle['OfficeID'];?>)"><?php echo $row_circle['OfficeName'];?></a>
    
	<?php  
	$query_division="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			INNER JOIN
			(
			SELECT
			hrtoffice.OfficeID
			FROM hrtoffice
			WHERE hrtoffice.OfficeID ='".$row_circle['OfficeID']."'
			) Circles ON Circles.OfficeID = hrtoffice.CircleID";
	$result_division=mysqli_query($conn, $query_division) or die(mysqli_error($conn));
	if(mysqli_num_rows($result_division)>0) { echo "<ul>";
	while($row_division=mysqli_fetch_array($result_division)) { ?>
   <li><a class="nav1" onClick="listPosts(<?php echo $row_division['OfficeID'];?>)"><?php echo $row_division['OfficeName'];?></a> 
   
    <?php
	$query_sub="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.DivisionID ='".$row_division['OfficeID']."'";
	$result_sub=mysqli_query($conn, $query_sub) or die(mysqli_error($conn));
	if(mysqli_num_rows($result_sub)>0) { echo "<ul>";
	while($row_sub=mysqli_fetch_array($result_sub)) { ?>
	<li><a class="nav1" onClick="listPosts(<?php echo $row_sub['OfficeID'];?>)"><?php echo $row_sub['OfficeName'];?></a>
    
    
     <?php
	$query_section="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.SubDivisionID ='".$row_sub['OfficeID']."'";
	$result_section=mysqli_query($conn, $query_section) or die(mysqli_error($conn));
	if(mysqli_num_rows($result_section)>0) { echo "<ul>";
	while($row_section=mysqli_fetch_array($result_section)) { ?>
	<li><a class="nav1" onClick="listPosts(<?php echo $row_section['OfficeID'];?>)"><?php echo $row_section['OfficeName'];?></a></li>
    
    
    <?php } /* end section while*/ echo "</ul></li>"; } /*end section if */ 
	
	} /* end sub division while*/ echo "</ul></li>"; } /*end sub division if 
	
	*/} /* end division while */ echo "</ul></li>";  }/* end division if 
	
	*/ }/* end circle zone */ echo "</ul>";}/* end circle if */ }/* end zone while */ ?>
    </ul>
    </div>
			</td>
            
			<!--<td valign="top" align="center">
				<select name="cboZone" onfocus="listPosts(this.value)" onchange="listPosts(this.value)" style="width:390px" size="20">
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone	= "SELECT * FROM hrtoffice WHERE ZoneID<>0 AND CircleID=0 AND DivisionID=0 ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>

					<?php }
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID<>0 AND DivisionID=0 ORDER BY OfficeName	";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>-->
			<!-- Other Posting Information START -->
			<td valign="top" align="center">
				<!-- place holder for offices diaplay-->
				<div id="holderPosts"><font color="#FF0000">Select an office from left side</font></div>
			</td>
			<!-- Other Posting Information END -->
		</tr>
		<!-- Select Offices END -->		
	</table>
	</form>
</td></tr>		
</table>