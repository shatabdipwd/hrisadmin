<link href="jquery_tree_js/style.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" href="jquery_tree_js1/jquery.treeview.css" />
	<script type="text/javascript" src="jquery_tree_js1/jquery.min.js"></script>
	<script src="jquery_tree_js1/jquery.cookie.js" type="text/javascript"></script>
	<script src="jquery_tree_js1/jquery.treeview.js" type="text/javascript"></script>
	<script type="text/javascript" src="jquery_tree_js1/demo.js"></script>
    

<table align="left" border="0" style="width:810px">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Create or Edit Posts of PWD:</td></tr>
	</table>
</td></tr>

<!-- Data Editing Form               -->
<tr><td>
	<form name="frmPosting" action="setPost.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="0" class="post-table" style="width:790px">
		<tr bgcolor="#999999">
			<td style="width:325px"><b>Select Office:</b></td>
			<td><b>Posts of the selected office:</b></td>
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
			WHERE hrtoffice.ZoneID = 0 AND hrtoffice.CircleID = 0 AND hrtoffice.DivisionID = 0 AND hrtoffice.SubDivisionID = 0 ";
	$result=mysqli_query($conn, $query) or die(mysqli_error($conn));
	while($row=mysqli_fetch_array($result)) {
	?>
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
	$query_division=$query="SELECT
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
	$query_sub=$query="SELECT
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
					
			<!-- Other Post Information START -->
			<td valign="top">
				<div id="post_list_table"></div>
				<table border="1" cellpadding="3" cellspacing="0" width="100%" id="post-entry" style="border-collapse: collapse;display:none;">
					<tr>
						<td width="45%" align="left"><b>Post Name:</b></td>
						<td width="55%" align="left"><input type="text" name="PostName" id="PostName"  /></td>
					</tr>
					<tr>
					<?php 
						$sqlDes="SELECT DesignationID, DesignationName FROM hrtdesignation Order by OrderID";
						$resultDes= mysqli_query($conn, $sqlDes);
					?>
					<td align="left"><b>Equivalent Designation:</b></td>
					<td align="left">
						<select name="DesignationID" id="DesignationID" onchange="JavaScript: document.frmPosting.PostName.value=this.options[this.selectedIndex].text">												
						<?php while ($rsDes = mysqli_fetch_array($resultDes)) { ?>
						<option value="<?php echo $rsDes['DesignationID']; ?>"><?php echo $rsDes['DesignationName']; ?></option>
						<?php } ?>
						</select>
					</td>
					</tr>					
					<tr>
						<td width="45%" align="left"><b>Phone (Off.):</b></td>
						<td width="55%" align="left"><input type="text" name="Phone" id="Phone"  /></td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Phone (Res.):</b></td>
						<td width="55%" align="left"><input type="text" name="PhoneRes" id="PhoneRes"  /></td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Fax:</b></td>
						<td width="55%" align="left"><input type="text" name="Fax" id="Fax"  /></td>
					</tr>
					<tr>
						<td width="45%" align="left"><b>Email:</b></td>
						<td width="55%" align="left"><input type="text" name="PEmail" id="PEmail"  /></td>
					</tr>
                    
                    
                     <tr>
						<td width="45%" align="left"><b>Civil or E/m:</b></td>
						<td width="55%" align="left"><select name="civilem" id="CivilEm" >
                        <option value="1">Civil</option>
                        <option value="2">E/M</option>
                        </select>
                        </td>
					</tr>
             
                    
                    <tr>
						<td width="45%" align="left"><b>Active:</b></td>
						<td width="55%" align="left"><input type="text" name="IsActive" id="IsActive"  /></td>
					</tr>
                    
                    <tr>
						<td width="45%" align="left"><b>Select Section:</b></td>
						<td width="55%" align="left"><select name="SectionID" id="SectionID" >
                        <option value="0">Not Applicable</option>
                        <option value="1">Section 01</option>
                        <option value="2">Section 02</option>
                        <option value="3">Section 03</option>
                        <option value="4">Section 04</option>
                        </select>
                        </td>
					</tr>
                    
					<tr>
						<td align="right">&nbsp;</td>
						<td align="left"><input type="hidden" name="post_edit" id="post_edit" value="add"  /><input type="submit" name="post_save" value="Save" style="width:60px;float:left;margin-right:5px;" class="pointer_cursor" /><span onclick="hidePostEntry()" class="cancel_btn pointer_cursor">Cancel</span></td>
					</tr>
				</table>					
			</td>
			<!-- Other Posting Information END -->
		</tr>
        
        
       
		<!-- Select Offices END -->
	</table>
	</form>
</td></tr>		
</table>