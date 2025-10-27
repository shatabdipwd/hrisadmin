<link href="jquery_tree_js/style.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" href="jquery_tree_js1/jquery.treeview.css" />
	<script type="text/javascript" src="jquery_tree_js1/jquery.min.js"></script>
	<script src="jquery_tree_js1/jquery.cookie.js" type="text/javascript"></script>
	<script src="jquery_tree_js1/jquery.treeview.js" type="text/javascript"></script>
	<script type="text/javascript" src="jquery_tree_js1/demo.js"></script>
<?php
	$iFlag = 0;
	if($_POST['btnSearch'] != "") {
		if($_SESSION['sessUserType'] == 1) {
			$sqlSearch = "SELECT * FROM hrpersonnel WHERE GradationNo='".fFormatString($_POST['txtSearchGradation'])."'";
		} else {
			$sqlSearch = "SELECT
					hrpersonnel.EmpID,
					hrpersonnel.GradationNo,
					hrpersonnel.FullName,
					hrofficial.ClassID
				FROM
					hrpersonnel
				Inner Join hrofficial ON hrofficial.EmpID = hrpersonnel.EmpID
				WHERE
					hrpersonnel.GradationNo = '".fFormatString($_POST['txtSearchGradation']) ."' AND hrofficial.ClassID = " . $_SESSION['sessUserType'];
					
		}
		$resultSearch = mysqli_query($conn, $sqlSearch);
		$rsSearch = mysqli_fetch_array($resultSearch);
		$_SESSION['sessEmpID'] = $rsSearch['EmpID'];
		$_SESSION['sessGradationNo'] = $rsSearch['GradationNo'];
		$_SESSION['sessFullName'] = $rsSearch['FullName'];
		check_editing_access($rsSearch['ClassID']);
		$iFlag = 1;
	}
?>

<table align="center" style="width:800px;">
<!-- Page Caption -->
<tr><td>
	<table align="center" cellpadding="0" cellspacing="0" border="0" style="width:805px;">
		<tr class="pageHeading"><td>Posting Records:</td></tr>
	</table>
</td></tr>
<!-- Page Caption -->

<!-- Search by emp id -->
<?php include("setgradation.php");?>

<!-- Searched Result Display -->
<tr><td>
	<?php
		$strGNo			=	$_SESSION['sessEmpID'];
		$strSQLSearch	= "SELECT
			hrpersonnel.EmpID,
			hrpersonnel.FullName AS SFullName,
			hrtpost.PostName AS SPostName,
			hrtoffice.OfficeName,
			hrposting.PostingID,
			hrtpayscale.PayScaleName,
			hrposting.FromDate,
			hrposting.ToDate,
			hrposting.LastPay,
			hrofficial.ClassID
		FROM
			hrpersonnel
			Inner Join hrposting ON hrpersonnel.EmpID = hrposting.EmpID
			Inner Join hrofficial ON hrpersonnel.EmpID = hrofficial.EmpID
			Inner Join hrtpost ON hrposting.PostID = hrtpost.postID
			Inner Join hrtoffice ON hrposting.OfficeID = hrtoffice.OfficeID
			LEFT JOIN hrtpayscale ON hrtpayscale.PayScaleID = hrposting.PayScaleID
		WHERE
			hrpersonnel.EmpID = ".$strGNo." ORDER BY hrposting.FromDate";
	
		$resultSQLSearch	= mysqli_query($conn, $strSQLSearch);
	
		if(mysqli_num_rows($resultSQLSearch) > 0) {
	?>
		
	<table align="center" cellpadding="2" cellspacing="0" border="1" style="border-collapse:collapse; width:810px;" bordercolor="#CC0000">
		<tr class="MenuCap"><td colspan="6">Posting History of <?php echo $_SESSION['sessFullName']; ?>:</td></tr>
		<tr bgcolor="#FFFFCC" class="HiRow">
			<td style="width:190px"><b>Post Name</b></td>
            <td style="width:115px"><b>Charge Type</b></td>
			<td style="width:235px"><b>Office Name</b></td>
			<td style="width:85px"><b>From</b></td>
			<td style="width:85px"><b>To</b></td>
			<!--<td style="width:100px"><b>Pay Scale</b></td>-->
			<td style="width:75px" align="center"><b>Action</b></td>
		</tr>
		<?php while($rsSQLSearch = mysqli_fetch_array($resultSQLSearch)) { ?>
		<tr class="HiRow">
			<td><?php echo $rsSQLSearch['SPostName']; ?></td>
            <td><?php if($rsSQLSearch['LastPay']==3) echo "Additional Charge"; elseif($rsSQLSearch['LastPay']==2) echo "Current Charge"; else echo "Regular Charge"; ?></td>
			<td><?php echo $rsSQLSearch['OfficeName']; ?></td>
			<td><?php echo date("d-m-Y",strtotime($rsSQLSearch['FromDate'])); ?></td>
			<td><?php
				if($rsSQLSearch['ToDate'] == "0000-00-00") {
					echo "Till Date";
				} else {
					echo date("d-m-Y",strtotime($rsSQLSearch['ToDate']));
				}
			?></td>
			<!--<td><?php echo $rsSQLSearch['PayScaleName'];?></td>-->
			<td align="center">
            <a href="postingUpdate.php?updateid=<?php echo $rsSQLSearch['PostingID']; ?>">Edit</a>  
            <?php if($_SESSION['sessUserType']!=5)  { ?>|<a href="postingDelete.php?id=<?php echo $rsSQLSearch['PostingID']; ?>" onclick="JavaScript:return(confirm('Are you sure to delete this posting?'));">Delete</a> <?php } ?></td>
		</tr>
	<?php } //while ?>
	</table>

	<?php } //if any record found
	else { 
		if($_SESSION['sessEmpID'] != "") { //if any employee is is set in session
	?>
	<table align="center" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#CC0000">
		<tr bgcolor="#FFFF99">
			<td><font color="#FF0000">No Posting Records Found.</font></td>
		</tr>
	</table>
	<?php 
		}//if there is any emp in session
	} // end if no records found ?>	
</td></tr>
<!-- Searched Result Display -->

<tr height="20"><td valign="bottom"><br /><br /><b style="color:red;"><!--Transfer This Employee To A New Office--></b></td></tr>


<!-- Data Editing Form               -->
<tr><td>
	<form name="frmPosting" action="postingBodyInsertAction.php" method="post" onsubmit="return checkEmpty();">
	<table align="left" cellpadding="2" cellspacing="0" border="1" width="100%" style="border-collapse:collapse" bordercolor="#999999">
		<tr bgcolor="#999999">
			<td style="width:400px"><b>Select Newly Posted Office:</b></td>
			<td><b>Other Posting Info.:</b></td>
		</tr>


		<!-- Select Offices START -->
		<tr>
			<!-- previoous selection module <td valign="top" align="center">
				<select name="cboZone" onfocus="listPosts(this.value)" onchange="listPosts(this.value)" style="width:390px" size="15">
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
				<?php } 
					$sqlZone= "SELECT * FROM hrtoffice WHERE ZoneID=0 AND CircleID=0 AND DivisionID<>0 ORDER BY OfficeName	";
					$resultZone	= mysqli_query($conn, $sqlZone);

					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>"><?php echo $rsZone['OfficeName']; ?></option>
				<?php }	?>
				</select> -->
			</td> 
            
            <td>
            
            <?php if($_SESSION['sessUserType']==5)  {
				
			$query_circle="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.OfficeID ='".$_SESSION['OfficeID']."'";
			$result_circle=mysqli_query($conn, $query_circle) or die(mysqli_error($conn));
			echo '<ul id="tree">';
			while($row_circle=mysqli_fetch_array($result_circle))
			{?>
				<li><a class="nav1" onClick="listPosts(<?php echo $row_circle['OfficeID'];?>)" style="cursor:pointer;"><?php echo $row_circle['OfficeName'];?></a></li>
			<?php }
			
			$query_division="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			INNER JOIN
			(
			SELECT
			hrtoffice.OfficeID
			FROM hrtoffice
			WHERE hrtoffice.OfficeID ='".$_SESSION['OfficeID']."'
			) Circles ON Circles.OfficeID = hrtoffice.CircleID
			WHERE hrtoffice.IsShow=1
			ORDER BY hrtoffice.OfficeName";
			$result_division=mysqli_query($conn, $query_division) or die(mysqli_error($conn));
			
			while($row_division=mysqli_fetch_array($result_division))
			
			{?>
				 <li><a class="nav1" onClick="listPosts(<?php echo $row_division['OfficeID'];?>)" style="cursor:pointer;"><?php echo $row_division['OfficeName'];?></a></li>
				
                <?php
				
			}
			echo "</ul>";
			?>
            
            
            <?php } else { ?>
            <div id="sidetree">
    <ul id="tree">
    <?php
	$query="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.ZoneID = 0 AND hrtoffice.CircleID = 0 AND hrtoffice.DivisionID = 0 ";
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
	<li><a class="nav1" onClick="listPosts(<?php echo $row_sub['OfficeID'];?>)"><?php echo $row_sub['OfficeName'];?></a></li>
    <?php } /* end sub division while*/ echo "</ul></li>"; } /*end sub division if */} /* end division while */ echo "</ul></li>";
	}/* end division if */
	}/* end circle zone */ echo "</ul>";}/* end circle if */ }/* end zone while */ ?>
    </ul>
    </div>
    <?php } ?>
    
    
    
    </td>
            
			<!-- Other Posting Information START -->
			<td>
				<table border="0" cellpadding="2" cellspacing="0" width="100%">
				<tr>
					<td valign="top" colspan="2"><b>Select Post:</b>						
					<!-- place holder for post combo -->
					<div id="holderPosts" style="margin-top:10px; margin-left:20px;"><font color="#FF0000"><b>Select an office from left side</b></font></div>
					</td>
				</tr>
                
				<tr>
					<td width="35%"><b>From Date:</b></td>
					<td width="65%"><input type="text" name="txtDateFrom" id="txtDateFrom" border="1" style="width:100px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateFrom'); return false;"><img src="images/calendar.png" border="0"></a> (dd-mm-yyyy)</td>
				</tr>
                
				<tr>
					<td><b>To Date:</b></td>
					<td><input type="text" name="txtDateTo" id="txtDateTo" border="1" style="width:100px" /><a href="#" onClick="cdp1.showCalendar(this, 'txtDateTo'); return false;"><img src="images/calendar.png" border="0"></a> (dd-mm-yyyy)</td>
				</tr>
                
			                
                <?php if($_SESSION['sessUserType']!=5) {?>
                <tr>
					<td><b>Pay Scale:</b></td>
					<td>
					<select name="cboPayScale" style="width:110px">
                    <option value=""> Select Pay Scale </option>
					<?php
						$sqlPayScale		= "SELECT * FROM hrtpayscale ORDER BY PayScaleName";
						$resultPayScale		= mysqli_query($conn, $sqlPayScale);
					
						while ($rsPayScale = mysqli_fetch_array($resultPayScale)) { ?>
						<option value="<?php echo $rsPayScale['PayScaleID']; ?>"><?php echo $rsPayScale['PayScaleName']; ?></option>
					<?php } ?>
					</select>
					</td>
				</tr>
                
				<tr>
					<td><b>Type of Charge:</b></td>
					<td>
                    <select name="txtLastPay" style="width:150px">
                    <option value="1">Regular Charge</option>
                    <option value="2">Current Charge</option>
                    <option value="3">Additional Charge</option>
                    </select>
                    
                    </td>
				</tr>
				<tr>
					<td><b>Reserve Info.:</b></td>
					<td><input type="text" name="txtDeputation" maxlength="250" border="1" style="width:215px" /></td>
				</tr>
				<tr>
					<td><b>Country:</b></td>
					<td>
					<select name="cboCountry" style="width:220px">
					<?php
						$sqlCountry		= "SELECT * FROM hrtcountry";
						$resultCountry	= mysqli_query($conn, $sqlCountry);
					
						while ($rsCountry = mysqli_fetch_array($resultCountry)) { ?>
						<option value="<?php echo $rsCountry['CountryID']; ?>"><?php echo $rsCountry['CountryName']; ?></option>
					<?php } ?>
					</select>
					</td>
				</tr>
                
                
               <!-- <tr>
					<td><b>Is Additional Charge?</b></td>
					<td><input type="text" name="txtAdditionalCharge" maxlength="250" border="1" style="width:100px" /></td>
				</tr>-->
                
                
                
                <?php } ?>
				<tr>
					<td>&nbsp;</td>
					<td><input type="submit" name="btnInsert" value="Save" style="width:80px" /></td>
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
