<table align="left" border="0">
<!-- Page Caption -->
<tr><td colspan="2">
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:805px;">
		<tr class="pageHeading"><td>Create or Edit User:</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->

<tr height="25"><td colspan="2" align="right">
<?php 
	if($err!=""){ echo '<strong style="color:#FF0000">'.$err.'</strong>'; }
	elseif($msg!=""){ echo '<strong style="color:#00CC00">'.$msg.'</strong>'; }	
?>
</td></tr>

<!-- Data Editing Form -->
<tr><td colspan="2">
	<form name="frmSubject" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onsubmit="return checkEmpty();">
		<table cellpadding="2" cellspacing="0" border="0" width="100%" id="office-entry">
			<tr bgcolor="#999999">
				<td style="width:420px"><b>List of Users</b></td>
				<td style="width:380px"><b id="entry-header">User Details</b></td>
			</tr>
			<!-- Select Offices START -->
			<tr>
				<td valign="top" style="border-right:1px solid #999999;">								
					<table border="0" cellpadding="4" cellspacing="0" width="100%" id="post-list">
						<tr bgcolor="#CECBBD">
							<td width="40%" align="left"><b>User Name</b></td>
							<td width="40%" align="left"><b>Access Level</b></td>
							<td width="20%" align="center"><b>Action</b></td>
						</tr>									
						<?php
						$sql="SELECT UserName, UserType FROM secuser ORDER BY UserName ASC";
						$result=mysqli_query($conn, $sql);
						$num_rows=mysqli_num_rows($result);

						if($num_rows > 0){
							$col=0;
							while($row=mysqli_fetch_array($result)){
							?>
							<tr <?php if($col % 2) { echo 'bgcolor="#CECBBD"';}else{ echo 'bgcolor="#ECE9D8"';} ?>>
								<td align="left"><?php echo $row['UserName'] ; ?></td>
								<td align="left">
									<?php 
										if($row['UserType']==1) echo 'Administrator';
										if($row['UserType']==2) echo 'Class 1';
										if($row['UserType']==3) echo 'Class 2';
										if($row['UserType']==4) echo 'Officer';
										if($row['UserType']==5) echo 'Office Admin';
										if($row['UserType']==6) echo 'Personal';
										if($row['UserType']==7) echo 'Account Admin';
										if($row['UserType']==8) echo 'Report Viewer';
									?>
								</td>
								<td align="center"><a href="#post-entry" onclick="getRecord('<?php echo $row['UserName']; ?>')">Edit</a></td>
							</tr>
							<?php 
							$col++;
							} 
						}
						else{
						?>
							<tr><td colspan="3" align="center">No record found.</td></tr>
						<?php } ?>
						<tr>
							<td></td>
							<td></td>
							<td align="center">
							<a href="javascript:void(0);" onclick="addNew();">Add New</a>
							</td>
						</tr>				  
					</table>

				</td>


				<!-- Other Office Information START -->
				<td valign="top">
					<table border="0" cellpadding="5" cellspacing="0" width="100%" id="post-entry">
						<tr>
							<td width="40%" align="right"><b>User Name:</b></td>
							<td width="60%" align="left"><input type="text" name="UserName" id="UserName"  /></td>
						</tr>
						<tr>
							<td width="40%" align="right"><b>User Type:</b></td>
							<td width="60%" align="left">	
								<select name="UserType" id="UserType" style="width:152px;margin-left:0;" >
									<option value="1">Administrator</option>
									<option value="2">Class 1</option>
									<option value="3">Class 2</option>
									<option value="4" selected="selected">Officer</option>
                                    <option value="5">Office Admin</option>
                                    <option value="6">Personal</option>
                                    <option value="7">Account Admin</option>
                                    <option value="8">Report Viewer</option>
								</select>
							</td>
						</tr>
						<tr>
							<td width="40%" align="right"><b>Password:</b></td>
							<td width="60%" align="left"><input type="password" name="UserPassword" id="UserPassword"  /></td>
						</tr>
						<tr>
							<td width="40%" align="right"><b>Confirm Password:</b></td>
							<td width="60%" align="left"><input type="password" name="ConfPassword" id="ConfPassword"  /></td>
						</tr>
                        
                        <tr>
							<td width="40%" align="right"><b>Office:</b></td>
							<td width="60%" align="left"><select name="OfficeID" id="OfficeID" style="width:210px;margin-left:0;">
                            <option value="0">Select Office</option>
                            <?php
							$sqlCircle= "SELECT db_hr.hrtoffice.OfficeID, db_hr.hrtoffice.OfficeName
							FROM db_hr.hrtoffice
							WHERE
							db_hr.hrtoffice.ZoneID NOT IN (0, 165)
							AND
							db_hr.hrtoffice.IsShow = 1
							AND
							db_hr.hrtoffice.OfficeID NOT IN (542, 598, 577, 10, 576, 39, 40, 41, 172, 173, 174, 175, 475)
							ORDER BY db_hr.hrtoffice.OfficeName ASC";
							$resultCircle	= mysqli_query($conn, $sqlCircle);
							while ($rsCircle = mysqli_fetch_array($resultCircle)) { ?>
					<option value="<?php echo $rsCircle['OfficeID']; ?>"><?php echo $rsCircle['OfficeName']; ?></option>
							<?php }
							$sqlDivision	= "SELECT db_hr.hrtoffice.OfficeID, db_hr.hrtoffice.OfficeName 
							FROM db_hr.hrtoffice 
							WHERE db_hr.hrtoffice.CircleID!=0 
							AND db_hr.hrtoffice.IsShow = 1 
							AND db_hr.hrtoffice.CircleID NOT IN (0, 166, 168, 475)
							ORDER BY db_hr.hrtoffice.OfficeName ASC";
							$resultDivision	= mysqli_query($conn, $sqlDivision);
							while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
							<option value="<?php echo $rsDivision['OfficeID']; ?>"><?php echo $rsDivision['OfficeName']; ?></option>
							 <?php }?>
                            </select>
                            </td>
						</tr>
                       
						<tr>
							<td align="right">&nbsp;</td>
							<td align="left">
							<input type="hidden" name="edit_id" id="edit_id" value=""  />
							<input type="submit" name="save" value="Save" style="width:60px;float:left;margin-right:5px;"  class="pointer_cursor" /></td>
						</tr>
					</table>


				</td>
			</tr>
		</table>		

		</form>
		</td>
		<!-- Other Posting Information END -->
	</tr>
	<!-- Select Offices END -->
</table>