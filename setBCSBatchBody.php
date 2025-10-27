<table align="left" border="0">
<!-- Page Caption -->
<tr><td colspan="2">
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Create or Edit BCS Batch Name:</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->

<tr height="25"><td colspan="2" align="right">
<?php 
	if($err!=""){ echo '<strong style="color:#FF0000">'.$err.'</strong>'; }
	elseif($msg!=""){ echo '<strong style="color:#00CC00">'.$msg.'</strong>'; }	
?>
</td></tr>

<!-- Data Editing Form               -->
<tr><td colspan="2">
	<form name="frmBCSBatch" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onSubmit="return checkEmpty();">
		<table cellpadding="2" cellspacing="0" border="0" width="100%" id="office-entry">
			<tr bgcolor="#999999">
				<td style="width:420px"><b>List of BCS Batches</b></td>
				<td style="width:380px"><b id="entry-header">BCS Batch Name</b></td>
			</tr>
			<!-- Select Offices START -->
			<tr>
				<td valign="top" style="border-right:1px solid #999999;">
					<table border="0" cellpadding="4" cellspacing="0" width="100%" id="post-list">
						<tr bgcolor="#CECBBD">
							<td width="70%" align="left"><b>Batch Name</b></td>
							<td width="30%" align="center"><b>Action</b></td>
						</tr>
						<?php
						$sql="SELECT * FROM hrtbcsbatch WHERE IsActive=1 ORDER BY BatchName";
						$result=mysqli_query($conn, $sql);
						$num_rows=mysqli_num_rows($result);

						if($num_rows > 0){
							$col=0;
							while($row=mysqli_fetch_array($result)){
							?>
							<tr <?php if($col % 2){ echo 'bgcolor="#CECBBD"';}else{ echo 'bgcolor="#ECE9D8"';} ?>>
								<td width="70%" align="left"><?php echo $row['BatchName'] ; ?></td>
								
                    <td width="30%" align="center"><a href="javascript:void(0);" onClick="getRecord(<?php echo $row['BatchID']; ?>)">Edit</a>
                    &nbsp; &nbsp; <a onClick='return confirmDelete();' href="delete.php?type=batch&bid=<?php echo $row['BatchID'];?>">Delete</a></td>
							</tr>
							<?php 
							$col++;
							} 
						}
						else{
						?>
						<tr><td colspan="2" align="center">No BCS Batch Found.</td></tr>
						<?php } ?>
						<tr>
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
							<td width="40%" align="right"><b>Batch Name:</b></td>
							<td width="60%" align="left"><input type="text" name="BatchName" id="BatchName"  /></td>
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