<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Find Staffs And Posting</td></tr>
</table>

<form name="frmPublicationType" action="rptFindStaffs.php" method="post">
	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Search Staff:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">

        
          <tr class="HiRow">
			
			<td>Select Class:</td>
			<td>
				<select name="class" id="class"  style="width:270px" onchange="loaddesignation(this.value)" onfocus="selRadio(1);">
                <option value="">Select Class</option>
				<?php
					$sqlClass		= "SELECT * FROM  hrtempclass WHERE hrtempclass.EmpClassID NOT IN (1,2,3,6) ORDER BY EmpClassID ASC";
					$resultClass	= mysqli_query($conn,$sqlClass);
	
					while ($rsClass = mysqli_fetch_array($resultClass)) { ?>
					<option value="<?php echo $rsClass['EmpClassID']; ?>" <?php if($_POST['class']==$rsClass['EmpClassID']) echo "selected";?>><?php echo $rsClass['EmpClassName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>
        
        
        
        <tr class="HiRow">
			
			<td>Select Designation:</td>
			<td>
            <div id="designation">
				<select name="designation" style="width:270px">
                <option value="">Select Designation</option>
				<?php
				if($_POST['class']) {
					$sqlDesignation		= "SELECT * FROM hrtdesignation WHERE hrtdesignation.class='".$_POST['class']."' ORDER BY OrderID ASC";
				}
				else {
					$sqlDesignation		= "SELECT * FROM hrtdesignation WHERE hrtdesignation.class NOT IN (2,3) ORDER BY OrderID ASC";
				}
					
					$resultDesignation	= mysqli_query($conn,$sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['designation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>
        
        

		<tr class="HiRow">
			
			<td style="width:110px">Select Zone:</td>
			<td style="width:280px">
				<select name="zone" id="zone"  style="width:270px" onchange="loadcircle(this.value)" onfocus="selRadio(2);">
                <option value="">Select Zone Office</option>
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE hrtoffice.IsShow=1 AND hrtoffice.IsActive=1 AND ZoneID=0 AND CircleID=0 AND DivisionID=0 AND hrtoffice.OfficeID !=165 ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn,$sqlZone);
	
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
					$resultCircle	= mysqli_query($conn,$sqlCircle);
	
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
					$resultDivision	= mysqli_query($conn,$sqlDivision);
	
					while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['division']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
				<?php } ?>
				</select>
                </div>
			</td>
		</tr>

		<tr>
			<td>&nbsp;</td>
			<td align="left"><input type="submit" name="btnSearch" value="Search" style="width:100px" /></td>
		</tr>
	</table>
	</td></tr>
	</table>
	<!-- end of search criteria -->
</form>

<?php
	//if search button is clicked only then the resuly will be displayed 
	if($_POST['btnSearch'] != "") {
	if($_POST['class']) { $where.=' AND hrofficial.ClassID='.$_POST['class']; } else {$where.=' AND hrofficial.ClassID IN (4,5)'; }
	if($_POST['designation']) $where.=' AND hrtdesignation.DesignationID='.$_POST['designation'];
	
	if($_POST['zone'] && $_POST['circle']=='' && $_POST['division']=='')
	{
		$officeid=$_POST['zone'];
		$query_circle="SELECT
			hrtoffice.OfficeID,
			hrtoffice.OfficeName
			FROM hrtoffice
			WHERE hrtoffice.IsShow=1
			AND hrtoffice.ZoneID ='".$_POST['zone']."'";
	$result_circle=mysqli_query($conn,$query_circle) or die(mysqli_error($conn));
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
			$result_division=mysqli_query($conn,$query_division) or die(mysqli_error($conn));
			while($row_division=mysql_fetch_array($result_division))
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
			$result_division=mysqli_query($conn,$query_division) or die(mysqli_error($conn));
			while($row_division=mysql_fetch_array($result_division))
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
?>
<div class="mainblock">
<table align="center" style="width:810px; border-collapse:collapse;">
	<tr style="font-weight:bold; background-color:rgba(31, 34, 30, 0.09);">
		<td style="width:20px">Sl.</td>
		<!--<td style="width:40px">Grad No.</td>-->
		<td style="width:200px">Full Name</td>
		<td style="width:100px">Designation</td>
        <td style="width:100px">Status</td>
		<td style="width:170px">Posting</td>
        <td style="width:80px">Release</td>
	</tr>
<?php
	$sqlVacantSince="SELECT 
		hrpersonnel.GradationNo,
		hrpersonnel.OrderID,
		hrpersonnel.EmpID,
		hrpersonnel.FullName,
		hrtdesignation.DesignationName,
		hrtoffice.OfficeName,
		hrtoffice.OfficeID,
		hrtoffice.OfficeNameBn,
		hrofficial.JobStatusRemarks,
		hrofficial.JobStatusID,
		hrjobstatus.JobStatus_ForPublic,
		hrtemptype.EmpTypeName,
		posting.FromDate
		FROM
		hrpersonnel   
		INNER JOIN hrofficial ON hrpersonnel.EmpID=hrofficial.EmpID   
		LEFT JOIN hrtdesignation ON hrtdesignation.DesignationID=hrofficial.CurrentDesignationID 
		LEFT JOIN hrtpost ON hrtpost.EmpID = hrpersonnel.EmpID
		LEFT JOIN hrtoffice ON hrtoffice.OfficeID = hrtpost.OfficeID
		LEFT JOIN hrjobstatus ON hrjobstatus.ID = hrofficial.JobStatusID
		LEFT JOIN hrtemptype ON hrtemptype.EmpTypeID=hrofficial.TypeID
		LEFT JOIN
		(
		SELECT 
			hrposting.EmpID,
			MAX(hrposting.FromDate) AS FromDate
		FROM hrposting
		GROUP BY hrposting.EmpID
		) AS posting ON posting.EmpID=hrtpost.EmpID
		WHERE hrofficial.JobStatusID!=2 AND hrofficial.JobStatusID!=3 AND hrofficial.JobStatusID!=4 AND hrofficial.JobStatusID!=10 AND hrofficial.JobStatusID!=15
		AND hrpersonnel.OrderID!=0
		". $where ."
		ORDER BY hrtoffice.OfficeID ASC, hrpersonnel.FullName ASC;";

	$resultVacantSince	= mysqli_query($conn,$sqlVacantSince, $connHR);
	$i=0;
	while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) 
	{
		$i++;
 ?>
	<tr>
		<td><?php echo $i; ?></td>
		<!--<td><?php echo $rsVacantSince['GradationNo']; ?></td>-->
		<td><?php echo $rsVacantSince['FullName']; ?></td>
		<td><?php echo $rsVacantSince['DesignationName']; ?></td>
        <td><?php echo $rsVacantSince['EmpTypeName']; ?></td>
		<td><?php echo $rsVacantSince['OfficeName']; ?></td>
      <td> <?php $query="select * from hrreleaserequest where IsReleased=1 AND EmpID='".$rsVacantSince['EmpID']."'";
	$result=mysqli_query($conn,$query) or die(mysqli_error($conn));
	if(mysql_num_rows($result)>=1)
	{
	echo "<b>Requested<b>";
	}
	else { ?>
        <a href="releaseRequest.php?EmpID=<?php echo $rsVacantSince['EmpID']; ?>&OfficeID=<?php echo $rsVacantSince['OfficeID']; ?>" onclick="JavaScript:return(confirm('Are you sure you want to request for releasing this employee?'));">Request Now</a>
        <?php } ?>
        </td>
	</tr>
<?php 	} 
		echo "<tr><td colspan='6' align='center'><b>Total ".$i." officers listed</b></td></tr>";
?>
</table>
</div>
<?php 
} // end of btnSearch
?>