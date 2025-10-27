<table align="left" border="0">
<!-- Page Caption -->
<tr><td colspan="2">
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:805px;">
		<tr class="pageHeading"><td>Create or Edit Financial Code:</td></tr>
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
				<td style="width:380px"><b id="entry-header">Code Details</b></td>
			</tr>
			<!-- Select Offices START -->
			<tr>
				<td valign="top" style="border-right:1px solid #999999;">								
					<table border="0" cellpadding="4" cellspacing="0" width="100%" id="post-list">
						<tr bgcolor="#CECBBD">
							<td width="40%" align="left"><b>Code No - Name</b></td>
							<td width="40%" align="left"><b>Code No - Name (BN)</b></td>
							<td width="20%" align="center"><b>Action</b></td>
						</tr>									
						<?php
						$sql="SELECT * FROM tbl_code ORDER BY CodeNo ASC";
						$result=mysqli_query($conn, $sql);
						$num_rows=mysqli_num_rows($result);

						if($num_rows > 0){
							$col=0;
							while($row=mysqli_fetch_array($result)){
							?>
							<tr <?php if($col % 2) { echo 'bgcolor="#CECBBD"';}else{ echo 'bgcolor="#ECE9D8"';} ?>>
								<td align="left"><?php echo $row['CodeNo'].'-'. $row['CodeName'] ; ?></td>
                                <td align="left"><?php echo $row['CodeNoBN'].'-'. $row['CodeNameBN'] ; ?></td>
								
								<td align="center"><a href="#post-entry" onclick="getRecord('<?php echo $row['CodeNo']; ?>')">Edit</a></td>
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
							<td width="40%" align="right"><b>Code No:</b></td>
							<td width="60%" align="left"><input type="text" name="CodeNo" id="CodeNo"  /></td>
						</tr>
                        
						<tr>
							<td width="40%" align="right"><b>Code Name:</b></td>
							<td width="60%" align="left"><input type="text" name="CodeName" id="CodeName"  /></td>
						</tr>
                        
                         <tr>
							<td width="40%" align="right"><b>Code No in BN:</b></td>
							<td width="60%" align="left"><input type="text" name="CodeNoBN" id="CodeNoBN"  /></td>
						</tr>
                        
                        
                        <tr>
							<td width="40%" align="right"><b>Code Name in BN:</b></td>
							<td width="60%" align="left"><input type="text" name="CodeNameBN" id="CodeNameBN"  /></td>
						</tr>
                        
						<!--<tr>
							<td width="40%" align="right"><b>Parent Code:</b></td>
							<td width="60%" align="left">	
								<select name="UserType" id="UserType" style="width:152px;margin-left:0;" >
									<option value="0">No Parent</option>
									<option value="2">Class 1</option>
									<option value="3">Class 2</option>
									<option value="4" selected="selected">Officer</option>
                                    <option value="5">Office Admin</option>
                                    <option value="6">Personal</option>
                                    <option value="7">Account Admin</option>
								</select>
							</td>
						</tr>-->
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