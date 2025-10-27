<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:810px">
<tr><td>
	<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
		<tr class="pageHeading"><td>Promotion Particulars:</td></tr>
	</table>
</td></tr>


<?php include("setgradation.php");?>
<tr><td>&nbsp;</td></tr>


<tr><td>
	<?php
	$iUpdateID				= $_REQUEST['updateid'];
	$_SESSION['UpdateID']	= $iUpdateID;

	$sqlPromotionUpd	= "SELECT * FROM hrpromotion WHERE PromotionID=".$_SESSION['UpdateID'];
	$resultPromotionUpd	= mysqli_query($conn, $sqlPromotionUpd);
	$rsPromotionUpd = mysqli_fetch_array($resultPromotionUpd);
	?>
	<?php if ($_SESSION['UpdateID'] == NULL) { ?>
	<form name="frmPromotion" action="promotionBodyAction.php" method="post" onSubmit="return checkEmpty();">
	<?php } else { ?>
	<form name="frmPromotion" action="promotionUpdateBodyAction.php" method="post">
	<?php } ?>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
		<tr bgcolor="#999999" style="font-weight:bold">
			<td style="width:135px">Designation</td>
			<td style="width:110px">Nature of Prom</td>
			<td style="width:70px">Memo No.</td>
			<td style="width:80px">Memo Date</td>
			<td style="width:80px">Joining Date</td>
			<td style="width:90px">Pay Scale</td>
            <td style="width:140px">Posting</td>
			<td>&nbsp;</td>
		</tr>
		<tr>

<!-- designation -->
<td>
<select name="cboDesignation" style="width:130px">
<?php
$sqlDesignation		= "SELECT * FROM hrtdesignation";
$resultDesignation	= mysqli_query($conn, $sqlDesignation);

while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($rsPromotionUpd['DesignationID'] == $rsDesignation['DesignationID']) echo "selected" ?> ><?php echo $rsDesignation['DesignationName']; ?></option>
<?php } ?>
</select>
</td>


<!-- Nature of Promotion  -->
<td>
<select name="cboNatureOfPromotion" style="width:105px">
<option value="1" <?php if($rsPromotionUpd['NatureOfPromotionID'] == 1) echo "selected" ?> >Current Charge</option>
<option value="2" <?php if($rsPromotionUpd['NatureOfPromotionID'] == 2) echo "selected" ?> >Regular</option>
</select>
</td>	

<!-- Memo No -->
<td><input type="text" name="txtMemoNo" maxlength="100" border="1" style="width:70px" value="<?php echo $rsPromotionUpd['MemoNo']; ?>" /></td>
			

<!-- Memo Date -->           
<td>
<?php
$strMemoDate = $rsPromotionUpd['MemoDate'];

$strYear	= substr($strMemoDate, 0,4);
$strMonth	= substr($strMemoDate, 5, 2);
$strDate	= substr($strMemoDate, 8, 2);
if($strMemoDate == "") {
$strMemoDate = "";
} else {
$strMemoDate = $strDate."-".$strMonth."-".$strYear;
}
?>
<input type="text" name="txtDateMemo" id="txtDateMemo" border="1" style="width:60px" value="<?php echo $strMemoDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateMemo'); return false;"><img src="images/calendar.png" border="0"></a>
</td>
			
<!-- Joining Date -->            
<td>
<?php
$strJoinDate = $rsPromotionUpd['JoinDate'];

$strYear	= substr($strJoinDate, 0,4);
$strMonth	= substr($strJoinDate, 5, 2);
$strDate	= substr($strJoinDate, 8, 2);
if($strJoinDate == "") {
$strJoinDate = "";
} else {
$strJoinDate = $strDate."-".$strMonth."-".$strYear;
}
?>
<input type="text" name="txtDateOfJoining" id="txtDateOfJoining" border="1" style="width:60px" value="<?php echo $strJoinDate; ?>" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateOfJoining'); return false;"><img src="images/calendar.png" border="0"></a>
</td>


<!-- Pay Scale -->
<td>
<select name="cboPayScale" style="width:80px">
<?php
$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
$resultPayScale		= mysqli_query($conn, $sqlPayScale);

while ($rsPayScale = mysqli_fetch_array($resultPayScale)) { ?>
<option value="<?php echo $rsPayScale['PayScaleID']; ?>" <?php if($rsPromotionUpd['PayScaleID'] == $rsPayScale['PayScaleID']) echo "selected" ?> ><?php echo $rsPayScale['PayScaleName']; ?></option>
<?php } ?>
</select>
</td>


<!-- Posting -->
<td>
<select name="cboPostOfficeID" style="width:140px">
<?php
$sqlPost		= "SELECT * FROM hrtoffice where OfficeName!='' ORDER BY OfficeName";
$resultPost		= mysqli_query($conn, $sqlPost);

while ($rsPost = mysqli_fetch_array($resultPost)) { ?>
<option value="<?php echo $rsPost['OfficeID']; ?>" <?php if($rsPromotionUpd['PostOfficeID'] == $rsPost['OfficeID']) echo "selected" ?> ><?php echo $rsPost['OfficeName']; ?></option>
<?php } ?>
</select>
</td>



			<td>
			<?php if ($_SESSION['UpdateID'] != NULL) { ?>
			<input type="submit" name="btnUpdate" value="Update" style="width:60px" />
			<?php } else { ?>
			<input type="submit" name="btnUpdate" value="Add" style="width:60px" />
			<?php } ?>
			</td>
		</tr>
	</table>
	</form>
</td></tr>

<tr><td>
	<table align="left" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<?php
		$sqlPromotion	= "SELECT
			PromotionID,
			PostOfficeID,
			hrtdesignation.OrderID,
			hrtdesignation.DesignationName,
			hrpromotion.NatureOfPromotionID,
			hrpromotion.MemoNo,
			hrpromotion.MemoDate,
			hrpromotion.JoinDate,
			hrtpayscale.PayScaleName,
			hrtoffice.OfficeName
		FROM
			hrpromotion
			Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrpromotion.DesignationID
			Inner Join hrtpayscale ON hrtpayscale.PayScaleID = hrpromotion.PayScaleID
			left join hrtoffice on hrtoffice.OfficeID= hrpromotion.PostOfficeID
		WHERE
			EmpID=".$_SESSION['sessEmpID']."
		ORDER BY
			hrpromotion.JoinDate ASC";
		$resultPromotion	= mysqli_query($conn, $sqlPromotion);

		$iCounter = 0;
		while ($rsPromotion = mysqli_fetch_array($resultPromotion)) {
		$iCounter++;
		if($iCounter == 1) {
			echo "<tr bgcolor='#CCCCCC'>";
		} else {
			echo "<tr bgcolor='#FFFFFF'>";
			$iCounter = 0;
		}
	 ?>
			<td style="width:135px"><?php echo $rsPromotion['DesignationName']; ?></td>
			<td style="width:110px">
				<?php
					if($rsPromotion['NatureOfPromotionID'] == 1) {
						echo "Current Charge";
					} else {
						echo "Regular";
					}
				?>
			</td>
			<td style="width:70px"><?php echo $rsPromotion['MemoNo']; ?></td>
			<td style="width:80px"><?php echo date("d-m-Y",strtotime($rsPromotion['MemoDate'])); ?></td>
			<td style="width:80px"><?php echo date("d-m-Y",strtotime($rsPromotion['JoinDate'])); ?></td>
			<td style="width:90px"><?php echo $rsPromotion['PayScaleName']; ?></td>
            <td style="width:140px"><?php echo $rsPromotion['OfficeName']; ?></td>
			<td align="center"><a href="promotionUpdate.php?updateid=<?php echo $rsPromotion['PromotionID']; ?>" title="Edit this Record">Edit</a></td>
		</tr>
	<?php } ?>
	</table>
</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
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
