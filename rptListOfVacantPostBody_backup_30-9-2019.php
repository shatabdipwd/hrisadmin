<table align="center" cellpadding="2" cellspacing="0" border="0" style="width:810px">
	<tr class="pageHeading"><td>Report: List of Vacant Posts</td></tr>
</table>

<form name="frmPublicationType" action="rptListOfVacantPost.php" method="post">
	<!-- search criteria -->
	<table align="center" cellpadding="0" cellspacing="0" border="1" style="width:420px; border-collapse:collapse" bordercolor="#CC0000">
	<tr height="18" class="MenuCap"><td>Search for Vacant Posts:</td></tr>
	<tr><td>
	<table cellpadding="2" cellspacing="0" border="0" width="100%">
		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="1" <?php if($_POST['rdoChoice']==1 || $_POST['rdoChoice']=='') echo "checked='checked'";?>  /></td>
			<td colspan="2"><span onclick="selRadio(0);" style="cursor:pointer">List All Vacant Posts of PWD</span></td>
		</tr>

		<tr class="HiRow">
			<td style="width:20px"><input type="radio" name="rdoChoice" value="2" <?php if($_POST['rdoChoice']==2) echo "checked='checked'";?> /></td>
			<td style="width:110px">By Zone:</td>
			<td style="width:280px">
				<select name="cboZone" style="width:270px" onfocus="selRadio(1);">
				<?php
					$sqlZone	= "SELECT * FROM hrtoffice WHERE hrtoffice.IsShow=1 AND hrtoffice.IsActive=1 AND ZoneID=0 AND CircleID=0 AND DivisionID=0 AND hrtoffice.OfficeID !=165 ORDER BY OfficeName";
					$resultZone	= mysqli_query($conn, $sqlZone);
	
					while ($rsZone = mysqli_fetch_array($resultZone)) { ?>
					<option value="<?php echo $rsZone['OfficeID']; ?>" <?php if($_POST['cboZone']==$rsZone['OfficeID']) echo "selected";?>><?php echo $rsZone['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="3" <?php if($_POST['rdoChoice']==3) echo "checked='checked'";?> /></td>
			<td>By Circle:</td>
			<td>
				<select name="cboCircle" style="width:270px" onfocus="selRadio(2);">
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
					<option value="<?php echo $rsCircle['OfficeID']; ?>" <?php if($_POST['cboCircle']==$rsCircle['OfficeID']) echo "selected";?>><?php echo $rsCircle['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="4" <?php if($_POST['rdoChoice']==4) echo "checked='checked'";?> /></td>
			<td>By Division:</td>
			<td>
				<select name="cboDivision" style="width:270px" onfocus="selRadio(3);">
				<?php
					$sqlDivision	= "SELECT db_hr.hrtoffice.OfficeID, db_hr.hrtoffice.OfficeName 
		FROM db_hr.hrtoffice 
		WHERE db_hr.hrtoffice.CircleID!=0 
		AND db_hr.hrtoffice.IsShow = 1 
		AND db_hr.hrtoffice.CircleID NOT IN (0, 166, 168, 475) 
		ORDER BY db_hr.hrtoffice.OfficeName ASC";
					$resultDivision	= mysqli_query($conn, $sqlDivision);
	
					while ($rsDivision = mysqli_fetch_array($resultDivision)) { ?>
					<option value="<?php echo $rsDivision['OfficeID']; ?>" <?php if($_POST['cboDivision']==$rsDivision['OfficeID']) echo "selected";?>><?php echo $rsDivision['OfficeName']; ?></option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<tr class="HiRow">
			<td><input type="radio" name="rdoChoice" value="5" <?php if($_POST['rdoChoice']==5) echo "checked='checked'";?> /></td>
			<td>By Designation:</td>
			<td>
				<select name="cboDesignation" style="width:270px" onfocus="selRadio(4);">
				<?php
					$sqlDesignation		= "SELECT * FROM hrtdesignation where hrtdesignation.IsSetup=1 ORDER BY OrderID ASC";
					$resultDesignation	= mysqli_query($conn, $sqlDesignation);
	
					while ($rsDesignation = mysqli_fetch_array($resultDesignation)) { ?>
					<option value="<?php echo $rsDesignation['DesignationID']; ?>" <?php if($_POST['cboDesignation']==$rsDesignation['DesignationID']) echo "selected";?>><?php echo $rsDesignation['DesignationName']; ?> </option>
				<?php } ?>
				</select>
			</td>
		</tr>

		<!--<tr class="HiRow">
			<td>&nbsp;</td>
			<td><b>Sorted By:</b></td>
			<td>
				<input type="checkbox" name="chkSortPostName" value="PostName" <?php if(isset($_POST["chkSortPostName"])) echo " checked='checked'" ?> />Post
				<input type="checkbox" name="chkSortOfficeName" value="OfficeName" <?php if(isset($_POST["chkSortOfficeName"])) echo " checked='checked'" ?> />Office
				<input type="checkbox" name="chkSortVacantDate" value="VacantDate" <?php if(isset($_POST["chkSortVacantDate"])) echo " checked='checked'" ?> />Vacant Since
			</td>
		</tr>-->
        
        
        	<tr class="HiRow">
			<td>&nbsp;</td>
			<td><b>Select Civil/EM:</b></td>
			<td>
				<input type="radio" name="allcivilem" value="" />All
				<input type="radio" name="allcivilem" value="1" />Civil
				<input type="radio" name="allcivilem" value="2" />E/M
			</td>
		</tr>
        
        
		<tr>
			<td colspan="2">&nbsp;</td>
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
        <!--<td>Post ID</td>-->
		<td style="width:300px">Office</td>
		<!--<td style="width:150px">Equivalent Desig.</td>
		<!--<td style="width:100px">Vacant Since</td>-->
	</tr>
	<?php
	
		if($_POST['allcivilem']) {
		$civilem="AND hrtpost.CivilEm=".$_POST['allcivilem'];
		}
		else {
			$civilem="AND hrtpost.CivilEm IN (1,2,3)";
		}
		
		
		if($_POST['rdoChoice']==1) //search by all vacant post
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
		}

		
		
		
		if($_POST['rdoChoice']==2) //searching by by zone office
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
								hrtpost.EmpID=0
								AND hrtoffice.IsShow = 1 AND hrtoffice.OfficeID!=1
								AND hrtpost.IsActive=1
								".$civilem."							
							AND hrtoffice.OfficeID=".$_POST['cboZone']." Order by hrtdesignation.DesignationID";
		} 
							//AND (hrtoffice.OfficeID=".$_POST['cboZone']." OR hrtoffice.ZoneID=".$_POST['cboZone'].") ".$strOrder;

		
		
		
		if($_POST['rdoChoice']==3) //searching by by circle office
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
								hrtpost.EmpID=0
								AND hrtoffice.IsShow = 1 AND hrtoffice.OfficeID!=1
								AND hrtpost.IsActive=1
								".$civilem."
							AND hrtoffice.OfficeID=".$_POST['cboCircle']." Order by hrtdesignation.DesignationID";
		}
		//AND (hrtoffice.OfficeID=".$_POST['cboCircle']." OR hrtoffice.CircleID=".$_POST['cboCircle'].") ".$strOrder;

		
		
		
		if($_POST['rdoChoice']==4) //searching by division office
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
								hrtpost.EmpID=0
								AND hrtoffice.IsShow = 1 AND hrtoffice.OfficeID!=1
								AND hrtpost.IsActive=1
								".$civilem."
								AND hrtoffice.OfficeID=".$_POST['cboDivision']." Order by hrtdesignation.DesignationID";
		}

		if($_POST['rdoChoice']==5) //searching by designation, excluding deputation postings
		{
			$sqlVacantSince =  "SELECT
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
								(hrtpost.EmpID=0)
								AND (hrtoffice.OfficeID NOT IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE (hrtoffice.OfficeID=165) OR (hrtoffice.OfficeID=172) OR (hrtoffice.ZoneID=165) OR (hrtoffice.ZoneID=172) OR (hrtoffice.ZoneID=11111) OR (hrtoffice.CircleID IN (SELECT hrtoffice.OfficeID FROM hrtoffice WHERE hrtoffice.ZoneID=165))))
								AND hrtoffice.IsShow = 1 AND hrtoffice.OfficeID!=1
								AND hrtpost.IsActive=1
								".$civilem."
								AND (hrtpost.DesignationID=".$_POST['cboDesignation'].") Order By hrtpost.OfficeID ASC";
		}

		$resultVacantSince	= mysqli_query($conn, $sqlVacantSince);
		$i=0;
	$ace=0;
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
	$sae_em=0;
		while ($rsVacantSince = mysqli_fetch_array($resultVacantSince)) {
			$i++;
				
	
		//if($_POST['rdoChoice']==1) //all vacant post
		//{
	
	if($rsVacantSince['CivilEm']==1) {
	if($rsVacantSince['DesignationID']==5)
	{
		$ace=$ace+1;
	}
	if($rsVacantSince['DesignationID']==4)
	{
		$se=$se+1;
	}
	if($rsVacantSince['DesignationID']==3)
	{
		$ee=$ee+1;
	}
	if($rsVacantSince['DesignationID']==2)
	{
		$sde=$sde+1;
	}
	if($rsVacantSince['DesignationID']==1)
	{
		$ae=$ae+1;
	}
	if($rsVacantSince['DesignationID']==7)
	{
		$sae=$sae+1;
	}
	}
	else {
	if($rsVacantSince['DesignationID']==5)
	{
		$ace_em=$ace_em+1;
	}
	if($rsVacantSince['DesignationID']==4)
	{
		$se_em=$se_em+1;
	}
	if($rsVacantSince['DesignationID']==3)
	{
		$ee_em=$ee_em+1;
	}
	if($rsVacantSince['DesignationID']==2)
	{
		$sde_em=$sde_em+1;
	}
	if($rsVacantSince['DesignationID']==1)
	{
		$ae_em=$ae_em+1;
	}
	if($rsVacantSince['DesignationID']==7)
	{
		$sae_em=$sae_em+1;
	}		
		
	}
	//}
	 ?>
	 	<tr>
			<td><?php echo $rsVacantSince['PostName']; ?></td>
            <!--<td><?php echo $rsVacantSince['PostID']; ?></td>-->
			<td><?php echo $rsVacantSince['OfficeName']; ?></td>
			<!--<td><?php echo $rsVacantSince['DesignationName']; ?></td>-->
			<!--<td><?php echo $rsVacantSince['VacantDate']; ?></td>-->
		</tr>
	<?php } ?>
		<tr>
			<td colspan="4" align="center"><b>Total <?php echo $i;?> vacant posts found</b></td>
		</tr>
</table>

<?php
//if($_POST['rdoChoice']==1) //all vacant post
//{
	?>
   <br><b>Designation Wise Vacant Post as Shown Below</b><br><br>
   <table>
   <tr><td>Designation</td><td>Civil</td><td>E/M</td></tr>
    <tr><td><b>Additional Chief Engineer</b></td><td><?php echo $ace;?></td><td><?php echo $ace_em;?></td></tr>
    <tr><td><b>Superintending Engineer</b></td><td><?php echo $se;?></td><td><?php echo $se_em;?></td></tr>
    <tr><td><b>Executive Engineer</b></td><td><?php echo $ee;?></td><td><?php echo $ee_em;?></td></tr>
    <tr><td><b>Sub-Divisional Engineer</b></td><td><?php echo $sde;?></td><td><?php echo $sde_em;?></td></tr>
    <tr><td><b>Assistant Engineer</b></td><td><?php echo $ae;?></td><td><?php echo $ae_em;?></td></tr>
    <tr><td><b>Sub-Assistant Engineer</b></td><td><?php echo $sae;?></td><td><?php echo $sae_em;?></td></tr>
    </table>
		<?php //}
			?>
</div>
<?php 
} // end of btnSearch
?>