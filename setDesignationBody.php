<table align="left" border="0">
<!-- Page Caption -->
<tr><td colspan="2">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Create or Edit Designation:</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->

<tr height="25">
	<td colspan="2" align="right">
	<?php 
		if($err!=""){ echo '<strong style="color:#FF0000">'.$err.'</strong>'; }
		elseif($msg!=""){ echo '<strong style="color:#00CC00">'.$msg.'</strong>'; }	
	?>
	</td>
</tr>

<!-- Data Editing Form               -->
<tr><td colspan="2">
	<form name="frmDesignation" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onSubmit="return checkEmpty();">
		<table cellpadding="2" cellspacing="0" border="0" width="100%" id="office-entry">
			<tr bgcolor="#999999">
				<td style="width:420px"><b>List of Designations</b></td>
				<td style="width:380px"><b id="entry-header">Designation Information</b></td>
			</tr>
			<!-- Select Offices START -->
			<tr>
				<td valign="top" style="border-right:1px solid #999999;">
					<table border="0" cellpadding="4" cellspacing="0" width="100%" id="post-list">
						<tr bgcolor="#CECBBD">
							<td width="40%" align="left"><b>Designation</b></td>
                            <td width="30%" align="left"><b>Bangla</b></td>
							<td width="30%" align="center"><b>Action</b></td>
						</tr>
						<?php
						$sql="SELECT * FROM hrtdesignation ORDER BY OrderID";
						$result=mysqli_query($conn, $sql);
						$num_rows=mysqli_num_rows($result);

						if($num_rows > 0){
							$col=0;
							while($row=mysqli_fetch_array($result)){
							?>
							<tr <?php if($col % 2){ echo 'bgcolor="#CECBBD"';}else{ echo 'bgcolor="#ECE9D8"';} ?>>
								<td width="40%" align="left"><?php echo $row['DesignationName'] ; ?></td>
                                <td width="40%" align="left"><?php echo $row['DesignationNameBn'] ; ?></td>
								<td width="20%" align="center"><a href="javascript:void(0);" onClick="getRecord(<?php echo $row['DesignationID']; ?>)">Edit</a></td>
							</tr>
							<?php 
							$col++;
							} 
						}
						else{
						?>
							<tr>
								<td colspan="2" align="center">No Designation Found.</td>
							</tr>
						<?php } ?>
						<tr>
							<td></td>
                            <td></td>
							<td align="center">
							<a href="javascript:void(0);" onClick="addNew();">Add New</a>
							</td>
						</tr>
					</table>
				</td>
				<!-- Other Office Information START -->
				<td valign="top">
					<table border="0" cellpadding="5" cellspacing="0" width="100%" id="post-entry">
						<tr>
							<td width="40%" align="right"><b>Designation:</b></td>
							<td width="60%" align="left"><input type="text" name="DesignationName" id="DesignationName"  /></td>
						</tr>
                        
                        <tr>
							<td width="40%" align="right"><b>Designation in Bangla:</b></td>
							<td width="60%" align="left"><input type="text" name="DesignationName" id="DesignationName"  /></td>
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