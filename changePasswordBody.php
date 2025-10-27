<?php
	if($_SESSION['sessEmpID'] == NULL) {
		header('Location: changePassword.php');
	}
	$msg=$_REQUEST['msg'];
?>

<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Change Password:</td></tr>
	</table>
</td></tr>


<?php include("setgradation.php");?>
<tr><td>&nbsp;</td></tr>


<tr><td>

	<table align="left" cellpadding="2" cellspacing="0" border="0" style="width:810px; border-collapse:collapse">
		
		<td><table width="52%" border="0" align="center" cellpadding="2" cellspacing="2" bordercolor="#E8E4E8" id="AutoNumber10" style="border-collapse: collapse">

              <form action="changePasswordAction.php" method="post" name="frmchangepass" id="frmchangepass" >

                

                 <tr>

                   <td height="19" colspan="3" class="message"><div align="center" style="color:red; font-weight:bold;"><?php echo $msg; ?></div></td>

                 </tr>



                <tr>

                  <td width="32%" height="19"><strong><font face="Tahoma" size="2">Old Password:</font></strong></td>

                  <td width="2%" height="19">&nbsp;</td>

                  <td width="66%" height="19"><font face="Tahoma" size="2">

                    <input type="password" size="26" maxlength="256" name="oldpass" />

                  </font><font color="#FF0000" face="Tahoma" size="2">*</font><font face="Tahoma" size="2">

                  </font></td>

                </tr>

                <tr>

                  <td width="32%" height="19"><strong><font face="Tahoma" size="2">New Password:</font></strong></td>

                  <td width="2%" height="19">&nbsp;</td>

                  <td width="66%" height="19"><font face="Tahoma" size="2">

                    <input type="password" size="26" maxlength="256" name="newpass" />

                  </font><font color="#FF0000" face="Tahoma" size="2">*</font></td>

                </tr>

                <tr>

                  <td width="32%" height="19"><strong><font face="Tahoma" size="2">Confirm Password:</font></strong></td>

                  <td width="2%" height="19">&nbsp;</td>

                  <td width="66%" height="19"><font face="Tahoma" size="2">

                    <input type="password" size="26" maxlength="256" name="connewpass" />

                  </font><font color="#FF0000" face="Tahoma" size="2">*</font></td>

                </tr>



                <tr>

                  <td width="32%" height="19">&nbsp;</td>

                  <td width="2%" height="19">&nbsp;</td>

                  <td width="66%" height="19"><font size="2" face="Tahoma,Arial,Verdana"><font face="Tahoma">

                    </font><font face="Tahoma">

                    <input type="submit" value="ChangePass" style="font-family: Boishakhi" name="changepass" onclick="return ValidationForm()" />

                  </font></font><font size="2" face="Tahoma">&nbsp; </font></td>

                </tr>

              </form>

            </table></td>
	</table>
	</form>
</td></tr>


<!--<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$sqlPosting	= "SELECT
			PostingID,
			hrposting.LPosition,
			hrposting.LOrganization,
			hrposting.LAddress,
			hrtcountry.CountryName,
			hrposting.FromDate,
			hrposting.ToDate,
			hrposting.LRemarks
		FROM
			hrtcountry
			Inner Join hrposting ON hrtcountry.CountryID = hrposting.CountryID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
			AND InLien=1
		ORDER BY
			hrposting.FromDate ASC";
		$resultPosting	= mysqli_query($conn, $sqlPosting);

		$iCounter = 0;
		while ($rsPosting = mysqli_fetch_array($resultPosting)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:102px"><?php echo $rsPosting['LPosition']; ?></td>
			<td style="width:102px"><?php echo $rsPosting['LOrganization']; ?></td>
			<td style="width:102px"><?php echo $rsPosting['LAddress']; ?></td>
			<td style="width:100px"><?php echo $rsPosting['CountryName']; ?></td>
			<td style="width:100px"><?php echo $rsPosting['FromDate']; ?></td>
			<td style="width:100px"><?php echo $rsPosting['ToDate']; ?></td>
			<td style="width:102px"><?php echo $rsPosting['LRemarks']; ?></td>
			<td align="center"><a href="lienUpdate.php?updateid=<?php echo $rsPosting['PostingID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
	</table>
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>-->
</table>



<table id="calendarTable">
	<tbody id="calendarTableHead">
		<tr>
			<td colspan="4" align="left">
				<select id="selectMonth">
					<option value="0">January</option>
					<option value="1">February</option>
					<option value="2">March</option>
					<option value="3">April</option>
					<option value="4">May</option>
					<option value="5">June</option>
					<option value="6">July</option>
					<option value="7">August</option>
					<option value="8">September</option>
					<option value="9">October</option>
					<option value="10">November</option>
					<option value="11">December</option>
				</select>
			</td>
			<td colspan="2" align="center"><select id="selectYear"></select></td>
			<td align="right"><a href="#" id="closeCalendarLink">X</a></td>
		</tr>
	</tbody>
	<tbody id="calendarTableDays">
		<tr id="calenderDaysIndex">
			<td>Mo</td><td>Tu</td><td>We</td><td>Thu</td><td>Fr</td><td>Sa</td><td>Su</td>
		</tr>
	</tbody>
	<tbody id="calendar"></tbody>
</table>
