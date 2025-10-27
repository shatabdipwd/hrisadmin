<?php
	include_once("common/connection.php");

	if(isset($_POST['office_id'])){
		$office_id=$_POST['office_id'];


		$sql="SELECT
			hrtpost.PostID,
			hrtpost.PostName,
			hrtpost.CivilEm,
			hrtpost.IsActive,
			hrtdesignation.DesignationID,
			hrtdesignation.DesignationName
			FROM hrtpost
			Inner Join hrtdesignation ON hrtdesignation.DesignationID = hrtpost.DesignationID 
			WHERE OfficeID =".$office_id." 
			ORDER BY PostName";
		$result = mysqli_query($conn, $sql);

		$res='';
		$res .='<table border="1" cellpadding="2" cellspacing="0" style="border-collapse: collapse" width="100%" id="post-list">
						<tr bgcolor="#CCCCCC">
							<td width="40%" align="left"><b>Post Name</b></td>
							<td width="40%" align="left"><b>Equivalent Designation</b></td>
							<td width="20%" align="right"><b>Action</b></td>
						</tr>';

		while($row = mysqli_fetch_array($result))
 		{	
		if($row['IsActive']==0) {	
			$res .='
					<tr style="background-color:#ff0000;">';
		}
		else 
		{	
			$res .='
					<tr>';
		}
			$res .='
						<td align="left">'.$row['PostName'].'</td>
						<td align="left">'.$row['DesignationName'].'</td>
						<td align="right"><a href="javascript:void(0)" onclick="editPost('.$row['PostID'].')">Edit</a>&nbsp;&nbsp;
						<a onClick="return confirmDelete();" href="delete.php?type=post&pid='.$row['PostID'].'">Delete</a></td>
					</tr>';
		}

		$res .=	'<tr><td colspan="3" align="right"><a href="javascript:void(0)" onclick="showPostEntry()">Add</a><input type="hidden" name="OfficeID" id="OfficeID" value="'.$office_id.'" /></td>
			</tr>
		</table>';

		echo $res;		
	}

	if(isset($_POST['post_id'])){
		$sql="SELECT PostID, PostName, DesignationID, Phone, PhoneRes, PEmail, Fax, CivilEm, IsActive,SectionID FROM hrtpost WHERE PostID=".$_POST['post_id'];
		$result=mysqli_query($conn, $sql);
		$row=mysqli_fetch_array($result);
		
		echo $row['PostID'].'#!#'.$row['PostName'].'#!#'.$row['DesignationID'].'#!#'.$row['Phone'].'#!#'.$row['PhoneRes'].'#!#'.$row['Fax'].'#!#'.$row['PEmail'].'#!#'.$row['CivilEm'].'#!#'.$row['IsActive'].'#!#'.$row['SectionID'];	
	}
?>