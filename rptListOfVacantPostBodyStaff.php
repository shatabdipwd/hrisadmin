<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>List of Vacant Posts (Staffs)</td></tr>
</table>

<form name="frmPublicationType" action="rptListOfVacantPostStaff.php" method="post">
	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Search for Vacant Posts:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">
		<!--<tr class="HiRow">
			
			<td colspan="2"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1 || $_POST['rdoChoice']=='') echo "checked='checked'";?>  /><span onclick="selRadio(0);" style="cursor:pointer">List All Vacant Posts of PWD</span></td>
		</tr>-->

				<tr class="HiRow">
			
			<td style="width:110px">Select Zone:</td>
			<td style="width:280px">
				<select name="zone" id="zone"  style="width:270px" onchange="loadcircle(this.value)" onfocus="selRadio(2);">
                <option value="">Select Zone Office</option>
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE hrtoffice.IsShow=1 AND hrtoffice.IsActive=1 AND ZoneID=0 AND CircleID=0 AND DivisionID=0 AND hrtoffice.OfficeID NOT IN (1,165,679,604) ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn, $sqlZone);
	
					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['zone']==$rsZone['OfficeID']) echo "selected";?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>
        
        
        <tr class="HiRow">
			
			<td>Select Circle:</td>
			<td>
            <div id="circle">
				<select name="circle" id="circle" style="width:270px"  onchange="loaddivision(this.value)" onfocus="selRadio(3);">
                <option value="">Select Circle Office</option>
				<?php
				if($_POST['zone']) { $wherezone.='AND hrtoffice.ZoneID='.$_POST['zone']; } else {$wherezone.=''; } 
					$sqlCircle= "SELECT hrtoffice.OfficeID, hrtoffice.OfficeName
						FROM hrtoffice
						WHERE
						hrtoffice.ZoneID NOT IN (0, 165)
						AND
						hrtoffice.IsShow = 1
						AND
						hrtoffice.OfficeID NOT IN (542, 598, 577, 10, 576, 39, 40, 41, 172, 173, 174, 175, 475)
						".$wherezone."
						ORDER BY hrtoffice.OfficeName ASC";
					$resultCircle	= mysqli_query($conn, $sqlCircle);
	
					while ($rsCircle = mysqli_fetch_array($resultCircle)) { ?>
					<option value="<?php echo $rsCircle['OfficeID']; ?>" <?php if($_POST['circle']==$rsCircle['OfficeID']) echo "selected";?>><?php echo $rsCircle['OfficeName']; ?></option>
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>

		

		<tr class="HiRow">
			
			<td>Select Division:</td>
			<td>
            <div id="division">
				<select name="division" style="width:270px" onfocus="selRadio(4);">
                <option value="">Select Division Office</option>
				<?php
		if($_POST['circle']) { $wherecircle.='AND hrtoffice.CircleID='.$_POST['circle']; } else {$wherecircle.=''; }
		$sqlDivision	= "SELECT hrtoffice.OfficeID, hrtoffice.OfficeName 
		FROM hrtoffice 
		WHERE hrtoffice.CircleID!=0 
		AND hrtoffice.IsShow = 1 
		AND hrtoffice.CircleID NOT IN (0, 166, 168, 475)
		".$wherecircle."
		ORDER BY hrtoffice.OfficeName ASC";
					$resultDivision	= mysqli_query($conn, $sqlDivision);
	
					while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['division']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>
        

		<tr class="HiRow">
			
			<td>Select Designation:</td>
			<td>
				<select name="cboDesignation" style="width:270px" onfocus="selRadio(4);">
                 <option value="">Select Designation</option>
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation 
										  where hrtdesignation.IsSetup=1 
										  AND hrtdesignation.class IN (4,5)
										  ORDER BY OrderID ASC";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['cboDesignation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>


        	
        
        
		<tr>
			<td>&nbsp;</td><td><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td>
		</tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>

<?php
	//if search button is clicked only then the resuly will be displayed
	if($_POST['btnSearch'] != "") {
		$strOrder = "";
		if(isset($_POST["chkSortPostName"])) {
			$strOrder 	= $_POST["chkSortPostName"];			
		}

		if(isset($_POST["chkSortOfficeName"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortOfficeName"];
			} else {
				$strOrder	= $_POST["chkSortOfficeName"];
			}
		}

		if(isset($_POST["chkSortVacantDate"])) {
			if($strOrder <> "") {
				$strOrder	= $strOrder.", ".$_POST["chkSortVacantDate"];
			} else {
				$strOrder	= $_POST["chkSortVacantDate"];
			}
		}

		if($strOrder <> "") {
			$strOrder = " ORDER BY ".$strOrder;
		}
?>
<div class="mainblock">
<table align="center" cellpadding="2" cellspacing="0" border="1" style="width:810px; border-collapse:collapse">
	<tr>
		<td style="width:230px">Post</td>
        <!-- <td>No of Post</td>-->
		<td style="width:300px">Office</td>
		<!--<td style="width:150px">Equivalent Desig.</td>
		<!--<td style="width:100px">Vacant Since</td>-->
	</tr>
	<?php
		/*if($_POST['rdoChoice']==1) //search by all vacant post
		{
			$sqlVacantSince = "SELECT
				hrtpost.PostID,
				hrtpost.PostName,
				hrtpost.CivilEm,
				hrtpost.VacantDate,
				hrtdesignation.DesignationName,
				hrtdesignation.DesignationID,
				hrtoffice.OfficeName
			FROM
				hrtpost
				Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
				Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
			WHERE
			(hrtoffice.OfficeID NOT IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE (hrtoffice.OfficeID=165) OR (hrtoffice.OfficeID=172) OR (hrtoffice.ZoneID=165) OR (hrtoffice.ZoneID=172) OR (hrtoffice.ZoneID=11111) OR (hrtoffice.CircleID IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID=165))))
			AND hrtoffice.IsShow = 1 AND hrtoffice.OfficeID!=1
			AND hrtpost.IsActive=1 
			".$civilem."
			AND (EmpID=0) Order By hrtpost.OfficeID ASC";
		} */

		
		
	if($_POST['zone'] && $_POST['circle']=='' && $_POST['division']=='')
	{
		$officeid=$_POST['zone'];
		$query_circle="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.IsShow=1
			AND hrtoffice.ZoneID ='".$_POST['zone']."'";
	$result_circle=mysqli_query($conn, $query_circle) or die(mysqli_error($conn));
	while($row_circle=mysqli_fetch_array($result_circle))
	{
		$officeid.=",".$row_circle['OfficeID'];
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
			) Circles ON Circles.OfficeID = hrtoffice.CircleID
			WHERE hrtoffice.IsShow=1
			ORDER BY hrtoffice.OfficeName";
			$result_division=mysqli_query($conn, $query_division) or die(mysqli_error($conn));
			while($row_division=mysqli_fetch_array($result_division))
			{
				$officeid.=",".$row_division['OfficeID'];
			}
	}
	$where.=' AND hrtoffice.OfficeID IN ('.$officeid.')';
	}
		
		
		if($_POST['circle'] && $_POST['division']=='')
	{
		$officeid=$_POST['circle'];
		$query_division="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			INNER JOIN
			(
			SELECT
			hrtoffice.OfficeID
			FROM hrtoffice
			WHERE hrtoffice.OfficeID ='".$_POST['circle']."'
			) Circles ON Circles.OfficeID = hrtoffice.CircleID
			WHERE hrtoffice.IsShow=1
			ORDER BY hrtoffice.OfficeName";
			$result_division=mysqli_query($conn, $query_division) or die(mysqli_error($conn));
			while($row_division=mysqli_fetch_array($result_division))
			{
				$officeid.=",".$row_division['OfficeID'];
			}
			$where.=' AND hrtoffice.OfficeID IN ('.$officeid.')';
	}
	
	if($_POST['division'])
	{
		$officeid=$_POST['division'];
		$where.=' AND hrtoffice.OfficeID IN ('.$officeid.')';
	}
	
	if($_POST['cboDesignation']) //searching by designation, excluding deputation postings
		{
			$where.='AND (hrtoffice.OfficeID NOT IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE (hrtoffice.OfficeID=165) OR (hrtoffice.OfficeID=172) OR (hrtoffice.ZoneID=165) OR (hrtoffice.ZoneID=172) OR (hrtoffice.ZoneID=11111) OR (hrtoffice.CircleID IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID=165))))';
			$where.="AND hrtpost.DesignationID=".$_POST['cboDesignation'];
		}
		
		
	$sqlVacantSince = "SELECT
								hrtpost.PostID,
								hrtpost.PostName,
								hrtpost.CivilEm,
								hrtpost.VacantDate,
								hrtdesignation.DesignationName,
								hrtdesignation.DesignationID,
								hrtoffice.OfficeName
							FROM
								hrtpost
								Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
								Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID
							WHERE
								hrtpost.EmpID=0
								AND hrtoffice.IsShow = 1 
								AND hrtoffice.OfficeID!=1
								AND hrtpost.IsActive=1
								AND hrtpost.civilem=3
								".$where." Order by  hrtoffice.OfficeID ASC, hrtdesignation.OrderID ASC";

		$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
		$i=0;
	/*$ace=0;
	$ace_em=0;
	$se=0;
	$se_em=0;
	$ee=0;
	$ee_em=0;
	$sde=0;
	$sde_em=0;
	$ae=0;
	$ae_em=0;
	$sae=0;
	$sae_em=0;*/
		while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
			$i++;
	 ?>
	 	<tr>
			<td><?php echo $rsVacantSince['DesignationName']; if($rsVacantSince['CivilEm']==2) echo "(E/M)"; ?></td>
            <!-- <td><?php echo $count; ?></td>-->
			<td><?php echo $rsVacantSince['OfficeName']; ?></td>
			<!--<td><?php echo $rsVacantSince['DesignationName']; ?></td>-->
			<!--<td><?php echo $rsVacantSince['VacantDate']; ?></td>-->
		</tr>
	<?php } ?>
		<tr>
			<td colspan="4" align="center"><b>Total <?php echo $i;?> vacant posts found</b></td>
		</tr>
</table>
<br><b>Designation Wise Vacant Post as Shown Below</b><br><br>
   <table>
   <tr><td>SL</td><td>Designation</td><td>No of Post</td></tr>
<?php
$query_summery="SELECT count(hrtpost.PostID) as noofpost,  hrtdesignation.DesignationName
				FROM hrtpost 
				Inner Join hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID 
				Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID 
				WHERE hrtpost.EmpID=0 
				AND hrtoffice.IsShow = 1 
				AND hrtoffice.OfficeID!=1 
				AND hrtpost.IsActive=1 
				AND hrtpost.civilem=3 
				".$where."
				GROUP BY hrtdesignation.DesignationID
				Order by hrtoffice.OfficeID ASC, hrtdesignation.OrderID ASC";
$result_summery=mysqli_query($conn, $query_summery) or die(mysqli_error($conn));
$i=o;
while ($row_summery=mysqli_fetch_array($result_summery)) { $i=$i=1;
	?>
     <tr><td><?php echo $i; ?><td><?php echo $row_summery['DesignationName'];?></td><td><?php echo $row_summery['noofpost'];?></td></tr>
		<?php } 	?>
        </table>
</div>
<?php 
} // end of btnSearch
?>