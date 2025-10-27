<table width="150" align="center" cellpadding="3" cellspacing="0" border="0" class="left_menu" style="background-color:rgba(31, 34, 30, 0.09);">
  

    <?php // } ?>
  
  
   <?php //if($_SESSION['sessUserType'] == 2) { ?>
   <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">-</span></a>SECTION AREA</td></tr>
	<tr><td valign="middle"><a href="allInfoUpdate.php" class="MenuLink">Update Information</a></td></tr>
	<tr><td valign="middle"><a href="rptFirstClassOfficersShort.php" class="MenuLink">Short PDS</a></td></tr>
    <!--<tr><td valign="middle"><a href="rptSecondClassOfficer.php" class="MenuLink">Sub-Assistant Engineers</a></td></tr>
	<!--<tr><td valign="middle"><a href="rptsearchPersonnel.php" class="MenuLink">PDS Printing </a></td></tr>
    <tr><td valign="middle"><a href="disciplinaryActions.php" class="MenuLink">Disciplinary Actions</a></td></tr> -->
      <?php if($_SESSION['sessUserType'] == 8) { ?>
   <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>PDS Information</td></tr>
	<tr><td valign="middle"><a href="rptFirstClassOfficer.php" class="MenuLink">Grade 9 & Above Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptSecondClassOfficer.php" class="MenuLink">Sub-Assistant Engineers</a></td></tr>
    <tr><td valign="middle"><a href="rptThirdClassOfficer.php" class="MenuLink">Class 3 Employees</a></td></tr>
    <tr><td valign="middle"><a href="rptFourthClassOfficer.php" class="MenuLink">Class 4 Employees</a></td></tr>
   
  <?php } else {?>
 
 
 <!-- if user is Personal  then sessUserType=6     Start from Here --> 
  <?php if($_SESSION['sessUserType'] == 6) { ?>
   <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>PDS INFO. UPDATE</td></tr>
   <tr><td valign="middle"><a href="rptPDSPersonal.php?rptid=<?php echo $_SESSION['sessEmpID']; ?>" class="MenuLink" target="_blank">Print PDS</a></td></tr>
	<tr><td valign="middle"><a href="generalInfoUpdate.php" class="MenuLink">Personal Information</a></td></tr>
	<tr><td valign="middle"><a href="spouse.php" class="MenuLink">Spouse Info.</a></td></tr>
	<tr><td valign="middle"><a href="child.php" class="MenuLink">Children Info.</a></td></tr>
	<tr><td valign="middle"><a href="language.php" class="MenuLink">Language Skill</a></td></tr>
	<tr><td valign="middle"><a href="education.php" class="MenuLink">Educational Info.</a></td></tr>
	<tr><td valign="middle"><a href="foreignTravel.php" class="MenuLink">Foreign Travel Info.</a></td></tr>
	<tr><td valign="middle"><a href="training.php" class="MenuLink">Training Info.</a></td></tr>
	<tr><td valign="middle"><a href="serviceExam.php" class="MenuLink">Service Exam.</a></td></tr>
	<tr><td valign="middle"><a href="qualification.php" class="MenuLink">Affiliations</a></td></tr>
	<tr><td valign="middle"><a href="honours.php" class="MenuLink">Honours/Awards</a></td></tr>
	<tr><td valign="middle"><a href="publications.php" class="MenuLink">Publications</a></td></tr>
	<tr><td valign="middle"><a href="otherServices.php" class="MenuLink">Previous Services</a></td></tr>
	<tr><td valign="middle"><a href="serviceInfo.php" class="MenuLink">Official Information</a></td></tr>
	<tr><td valign="middle"><a href="promotion.php" class="MenuLink">Promotion Particulars</a></td></tr>
	<tr><td valign="middle"><a href="disciplinaryActions.php" class="MenuLink">Disciplinary Actions</a></td></tr>
	<tr><td valign="middle"><a href="acrHistory.php" class="MenuLink">ACR History</a></td></tr>
	<tr><td valign="middle"><a href="leave.php" class="MenuLink">Leave History</a></td></tr>
	<tr><td valign="middle"><a href="posting.php" class="MenuLink">Posting</a></td></tr>
	<tr><td valign="middle"><a href="lien.php" class="MenuLink">Lien Info.</a></td></tr>
	<tr><td valign="middle"><a href="currentStatus.php" class="MenuLink">Job Status</a></td></tr>
    <tr><td valign="middle"><a href="changePassword.php" class="MenuLink">Change Password</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
   <?php  } else { ?>
   
   
 <!-- if user is Coordination  then sessUserType=7     Start from Here --> 
  <?php if($_SESSION['sessUserType'] == 7) { ?>
   <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>Account Section</td></tr>
   	<tr><td valign="middle"><a href="setCode.php" class="MenuLink">Add Financial Code</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
   <?php  } else { ?>
   
   
 <!-- if user is Office Admin  then sessUserType=5     Start from Here --> 
  <?php if($_SESSION['sessUserType'] == 5) { ?>
    <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=report" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">^</span></a>SEARCH PANEL</td></tr>
	<!-- display this link if user is not an administrator -->
	<!--<tr><td valign="middle"><a href="rptsearchPersonnel.php" class="MenuLink">PDS Printing</a></td></tr>-->
	<tr><td valign="middle"><a href="rptFindOfficers.php" class="MenuLink">Search Officers</a></td></tr>
        <tr><td valign="middle"><a href="rptFindStaffs.php" class="MenuLink">Search Staffs</a></td></tr>
        	<tr><td valign="middle"><a href="rptListOfVacantPost.php" class="MenuLink">Vacant Posts (Officers)</a></td></tr>
    <tr><td valign="middle"><a href="rptListOfVacantPostStaff.php" class="MenuLink">Vacant Posts (Staffs)</a></td></tr>
    <tr><td valign="middle"><a href="myemployee.php" class="MenuLink">List of Employee</a></td></tr>
    <tr><td valign="middle"><a href="releasedEmployee.php" class="MenuLink">Released Employee</a></td></tr>
    <!--<tr><td valign="middle"><a href="newEntry.php" class="MenuLink">Add New Employee</a></td></tr>-->
    
    <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=report" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">^</span></a>EDITING PANEL</td></tr>
	<tr><td valign="middle"><a href="generalInfo.php" class="MenuLink">Personal Information</a></td></tr>
    <tr><td valign="middle"><a href="spouse.php" class="MenuLink">Spouse Info.</a></td></tr>
	<tr><td valign="middle"><a href="child.php" class="MenuLink">Children Info.</a></td></tr>
	<tr><td valign="middle"><a href="language.php" class="MenuLink">Language Skill</a></td></tr>
	<tr><td valign="middle"><a href="education.php" class="MenuLink">Educational Info.</a></td></tr>
    	<tr><td valign="middle"><a href="foreignTravel.php" class="MenuLink">Tour Information</a></td></tr>
	<tr><td valign="middle"><a href="training.php" class="MenuLink">Training Info.</a></td></tr>
	<tr><td valign="middle"><a href="serviceExam.php" class="MenuLink">Service Exam.</a></td></tr>
	<tr><td valign="middle"><a href="qualification.php" class="MenuLink">Affiliations</a></td></tr>
	<tr><td valign="middle"><a href="honours.php" class="MenuLink">Honours/Awards</a></td></tr>
	<tr><td valign="middle"><a href="publications.php" class="MenuLink">Publications</a></td></tr>
	<tr><td valign="middle"><a href="otherServices.php" class="MenuLink">Previous Services</a></td></tr>
    
    <tr><td valign="middle"><a href="serviceInfo.php" class="MenuLink">Official Information</a></td></tr>
    <tr><td valign="middle"><a href="promotion.php" class="MenuLink">Promotion Particulars</a></td></tr>
    <tr><td valign="middle"><a href="posting.php" class="MenuLink">Posting Information</a></td></tr>
    	<tr><td valign="middle"><a href="disciplinaryActions.php" class="MenuLink">Disciplinary Actions</a></td></tr>
	<tr><td valign="middle"><a href="acrHistory.php" class="MenuLink">ACR History</a></td></tr>
	<tr><td valign="middle"><a href="leaveUpdate.php" class="MenuLink">Leave Information</a></td></tr>

    <tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=report" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">^</span></a>NEW ENTRY PANEL</td></tr>
    <tr><td valign="middle"><a href="addEmployee.php" class="MenuLink">Add New Employee</a></td></tr>
    <tr><td valign="middle"><a href="releaseEmployee.php" class="MenuLink">Release Request <br />(From Other Office)</a></td></tr>
     <tr><td valign="middle"><a href="employeeApproval.php" class="MenuLink">Newly Added Employee</a></td></tr>
    <!--<tr><td valign="middle"><a href="" class="MenuLink">Add New Post</a></td></tr>-->
	
    <tr><td valign="middle">&nbsp;</td></tr>
   <?php  } else { ?>

<?php if($_SESSION['TopMenu'] == "" || $_SESSION['TopMenu'] == "report") { ?>
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">-</span></a>REPORTS</td></tr>
	<!--<tr><td valign="middle"><a href="rptFirstClassOfficersShort.php" class="MenuLink">Short PDS</a></td></tr>
	<tr><td valign="middle"><a href="rptsearchPersonnel.php" class="MenuLink">PDS Printing</a></td></tr>-->
	<tr><td valign="middle"><a href="rptFindOfficers.php" class="MenuLink">Search Officers</a></td></tr>
    <tr><td valign="middle"><a href="rptFindStaffs.php" class="MenuLink">Search Staffs</a></td></tr>
	<tr><td valign="middle"><a href="rptFirstClassOfficer.php" class="MenuLink">Grade 9 & Above</a></td></tr>
	<tr><td valign="middle"><a href="rptSecondClassOfficer.php" class="MenuLink">Sub-Assistant Engineers</a></td></tr>
    <tr><td valign="middle"><a href="rptThirdClassOfficer.php" class="MenuLink">Class 3 Employees</a></td></tr>
    <tr><td valign="middle"><a href="rptFourthClassOfficer.php" class="MenuLink">Class 4 Employees</a></td></tr>
	<tr><td valign="middle"><a href="rptPostings.php" class="MenuLink">Current Postings</a></td></tr>	
    <tr><td valign="middle"><a href="rptPostingsUser.php" class="MenuLink">Postings Date</a></td></tr>
	<tr><td valign="middle"><a href="rptListOfVacantPost.php" class="MenuLink">Vacant Posts (Officers)</a></td></tr>
    <tr><td valign="middle"><a href="rptListOfVacantPostStaff.php" class="MenuLink">Vacant Posts (Staff)</a></td></tr>
	<tr><td valign="middle"><a href="rptDeputedOfficers.php" class="MenuLink">Officers in Deputation</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersInLien.php" class="MenuLink">Officers on Lien</a></td></tr>
	<tr><td valign="middle"><a href="rptReserveOfficers.php" class="MenuLink">Officers in Reserve</a></td></tr>
	<tr><td valign="middle"><a href="rptForeignOfficers.php" class="MenuLink">Officers in Foreign Countries</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersLeave.php" class="MenuLink">Officers on Leave</a></td></tr>
	<tr><td valign="middle"><a href="rptLPRDates.php" class="MenuLink">PRL Dates of Officers</a></td></tr>
    <tr><td valign="middle"><a href="employeeForApproval.php" class="MenuLink">Employee Added</a></td></tr>
    <tr><td valign="middle"><a href="loginUpdate.php" class="MenuLink">PDS Update List</a></td></tr>
    <tr><td valign="middle"><a href="TravelList.php" class="MenuLink">Foreign Travel Reports</a></td></tr>
	<!--<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Promotion Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Sel. Grade Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Senior Scale Eligibility</a></td></tr>
	<!--<tr><td valign="middle"><a href="rptNoPDS.php" class="MenuLink">PDS Not Submitted</a></td></tr>-->
	<tr><td valign="middle">&nbsp;</td></tr>

	<?php if($_SESSION['sessUserType'] != 4) { ?>
<!-- Menu Seperator -->
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>PDS INFO. UPDATE</td></tr>
	<tr><td valign="middle"><a href="newEntry.php" class="MenuLink">Add New Employee</a></td></tr>
	<tr><td valign="middle"><a href="generalInfo.php" class="MenuLink">Personal Information</a></td></tr>
	<tr><td valign="middle"><a href="spouse.php" class="MenuLink">Spouse Info.</a></td></tr>
	<tr><td valign="middle"><a href="child.php" class="MenuLink">Children Info.</a></td></tr>
	<tr><td valign="middle"><a href="language.php" class="MenuLink">Language Skill</a></td></tr>
	<tr><td valign="middle"><a href="education.php" class="MenuLink">Educational Info.</a></td></tr>
	<tr><td valign="middle"><a href="foreignTravel.php" class="MenuLink">Foreign Travel Info.</a></td></tr>
	<tr><td valign="middle"><a href="training.php" class="MenuLink">Training Info.</a></td></tr>
	<tr><td valign="middle"><a href="serviceExam.php" class="MenuLink">Service Exam.</a></td></tr>
	<tr><td valign="middle"><a href="qualification.php" class="MenuLink">Affiliations</a></td></tr>
	<tr><td valign="middle"><a href="honours.php" class="MenuLink">Honours/Awards</a></td></tr>
	<tr><td valign="middle"><a href="publications.php" class="MenuLink">Publications</a></td></tr>
	<tr><td valign="middle"><a href="otherServices.php" class="MenuLink">Previous Services</a></td></tr>
	<tr><td valign="middle"><a href="serviceInfo.php" class="MenuLink">Official Information</a></td></tr>
	<tr><td valign="middle"><a href="promotion.php" class="MenuLink">Promotion Particulars</a></td></tr>
	<tr><td valign="middle"><a href="disciplinaryActions.php" class="MenuLink">Disciplinary Actions</a></td></tr>
	<tr><td valign="middle"><a href="acrHistory.php" class="MenuLink">ACR History</a></td></tr>
	<tr><td valign="middle"><a href="leave.php" class="MenuLink">Leave History</a></td></tr>
	<tr><td valign="middle"><a href="posting.php" class="MenuLink">Posting</a></td></tr>
	<tr><td valign="middle"><a href="lien.php" class="MenuLink">Lien Info.</a></td></tr>
	<tr><td valign="middle"><a href="currentStatus.php" class="MenuLink">Job Status</a></td></tr>
    <tr><td valign="middle"><a href="changePasswordByAdmin.php" class="MenuLink">Change Password</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
	<?php } ?>

<!-- Menu Seperator -->
	<?php if($_SESSION['sessUserType'] == 1) { ?>
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=setup" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>SETUP</td></tr>
	<tr><td valign="middle"><a href="setUsers.php" class="MenuLink">User Administration</a></td></tr>
	<tr><td valign="middle"><a href="setOffice.php" class="MenuLink">Offices of PWD</a></td></tr>
	<tr><td valign="middle"><a href="setPost.php" class="MenuLink">Posts of PWD</a></td></tr>
	<tr><td valign="middle"><a href="setDesignation.php" class="MenuLink">Designations</a></td></tr>
	<tr><td valign="middle"><a href="setBCSBatch.php" class="MenuLink">BCS Batches</a></td></tr>
	<tr><td valign="middle"><a href="setPayScale.php" class="MenuLink">PayScales</a></td></tr>
	<tr><td valign="middle"><a href="setDegree.php" class="MenuLink">Academic Degree</a></td></tr>
	<tr><td valign="middle"><a href="setSubject.php" class="MenuLink">Major Subjects</a></td></tr>
	<tr><td valign="middle"><a href="setInstitute.php" class="MenuLink">Create Institutes</a></td></tr>
	<tr><td valign="middle"><a href="setTrTopic.php" class="MenuLink">Training Topics</a></td></tr>
	<tr><td valign="middle"><a href="setTrSponsor.php" class="MenuLink">Training Sponsors</a></td></tr>	
	<tr><td valign="middle"><a href="setAffiliation.php" class="MenuLink">Affiliations</a></td></tr>	
	<tr><td valign="middle"><a href="setLanguage.php" class="MenuLink">Language Names</a></td></tr>
	<tr><td valign="middle"><a href="setLeaveType.php" class="MenuLink">Leave Types</a></td></tr>
	<tr><td valign="middle"><a href="markClass1Retired.php" class="MenuLink">Mark Retired (Class 1)</a></td></tr>
	<tr><td valign="middle"><a href="markClass2Retired.php" class="MenuLink">Mark Retired (Class 2)</a></td></tr>
    <tr><td valign="middle"><a href="markClass1Retired.php?f=1" class="MenuLink">Mark Retired (Class 1) (Freedom Fighter)</a></td></tr>
	<tr><td valign="middle"><a href="markClass2Retired.php?f=1" class="MenuLink">Mark Retired (Class 2) (Freedom Fighter)</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
	<?php } //sessUserType=1 END ?>
<?php } ?>


<?php if($_SESSION['TopMenu'] == "edit") { ?>
	<?php if($_SESSION['sessUserType'] != 4) { ?>
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=setup" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">-</span></a>PDS INFO. UPDATE</td></tr>
	<tr><td valign="middle"><a href="newEntry.php" class="MenuLink">Add New Employee</a></td></tr>
	<tr><td valign="middle"><a href="generalInfo.php" class="MenuLink">Personal Information</a></td></tr>
	<tr><td valign="middle"><a href="spouse.php" class="MenuLink">Spouse Info.</a></td></tr>
	<tr><td valign="middle"><a href="child.php" class="MenuLink">Children Info.</a></td></tr>
	<tr><td valign="middle"><a href="language.php" class="MenuLink">Language Skill</a></td></tr>
	<tr><td valign="middle"><a href="education.php" class="MenuLink">Educational Info.</a></td></tr>
	<tr><td valign="middle"><a href="foreignTravel.php" class="MenuLink">Foreign Travel Info.</a></td></tr>
	<tr><td valign="middle"><a href="training.php" class="MenuLink">Training Info.</a></td></tr>
	<tr><td valign="middle"><a href="serviceExam.php" class="MenuLink">Service Exam.</a></td></tr>
	<tr><td valign="middle"><a href="qualification.php" class="MenuLink">Affiliations</a></td></tr>
	<tr><td valign="middle"><a href="honours.php" class="MenuLink">Honours/Awards</a></td></tr>
	<tr><td valign="middle"><a href="publications.php" class="MenuLink">Publications</a></td></tr>
	<tr><td valign="middle"><a href="otherServices.php" class="MenuLink">Previous Services</a></td></tr>
	<tr><td valign="middle"><a href="serviceInfo.php" class="MenuLink">Official Information</a></td></tr>
	<tr><td valign="middle"><a href="promotion.php" class="MenuLink">Promotion Particulars</a></td></tr>
	<tr><td valign="middle"><a href="disciplinaryActions.php" class="MenuLink">Disciplinary Actions</a></td></tr>
	<tr><td valign="middle"><a href="acrHistory.php" class="MenuLink">ACR History</a></td></tr>
	<tr><td valign="middle"><a href="leave.php" class="MenuLink">Leave History</a></td></tr>
	<tr><td valign="middle"><a href="posting.php" class="MenuLink">Posting</a></td></tr>
	<tr><td valign="middle"><a href="lien.php" class="MenuLink">Lien Info.</a></td></tr>
	<tr><td valign="middle"><a href="currentStatus.php" class="MenuLink">Job Status</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
	<?php } ?>
<!-- Menu Seperator -->
	<?php if($_SESSION['sessUserType'] == 1) { ?>
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=setup" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>SETUP</td></tr>
	<tr><td valign="middle"><a href="setUsers.php" class="MenuLink">User Administration</a></td></tr>
	<tr><td valign="middle"><a href="setOffice.php" class="MenuLink">Offices of PWD</a></td></tr>
	<tr><td valign="middle"><a href="setPost.php" class="MenuLink">Posts of PWD</a></td></tr>
	<tr><td valign="middle"><a href="setDesignation.php" class="MenuLink">Designations</a></td></tr>
	<tr><td valign="middle"><a href="setBCSBatch.php" class="MenuLink">BCS Batches</a></td></tr>
	<tr><td valign="middle"><a href="setPayScale.php" class="MenuLink">PayScales</a></td></tr>
	<tr><td valign="middle"><a href="setDegree.php" class="MenuLink">Academic Degree</a></td></tr>
	<tr><td valign="middle"><a href="setSubject.php" class="MenuLink">Major Subjects</a></td></tr>
	<tr><td valign="middle"><a href="setInstitute.php" class="MenuLink">Create Institutes</a></td></tr>
	<tr><td valign="middle"><a href="setTrTopic.php" class="MenuLink">Training Topics</a></td></tr>
	<tr><td valign="middle"><a href="setTrSponsor.php" class="MenuLink">Training Sponsors</a></td></tr>
	<tr><td valign="middle"><a href="setAffiliation.php" class="MenuLink">Affiliations</a></td></tr>	
	<tr><td valign="middle"><a href="setLanguage.php" class="MenuLink">Language Names</a></td></tr>
	<tr><td valign="middle"><a href="setLeaveType.php" class="MenuLink">Leave Types</a></td></tr>
	<tr><td valign="middle"><a href="markClass1Retired.php" class="MenuLink">Mark Retired (Class 1)</a></td></tr>
	<tr><td valign="middle"><a href="markClass2Retired.php" class="MenuLink">Mark Retired (Class 2)</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
	<?php } // sessUserType=1 END ?>



<!-- Menu Seperator -->
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=report" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">^</span></a>REPORTS</td></tr>
	<!-- display this link if user is not an administrator -->
	<tr><td valign="middle"><a href="rptsearchPersonnel.php" class="MenuLink">PDS Printing</a></td></tr>
	<tr><td valign="middle"><a href="rptFindOfficers.php" class="MenuLink">Search Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptFirstClassOfficer.php" class="MenuLink">Class 1 Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptSecondClassOfficer.php" class="MenuLink">Class 2 Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptPostings.php" class="MenuLink">Current Postings</a></td></tr>	
	<tr><td valign="middle"><a href="rptListOfVacantPost.php" class="MenuLink">List of Vacant Posts</a></td></tr>
	<tr><td valign="middle"><a href="rptDeputedOfficers.php" class="MenuLink">Officers in Deputation</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersInLien.php" class="MenuLink">Officers on Lien</a></td></tr>
	<tr><td valign="middle"><a href="rptReserveOfficers.php" class="MenuLink">Officers in Reserve</a></td></tr>
	<tr><td valign="middle"><a href="rptForeignOfficers.php" class="MenuLink">Officers in Foreign Countries</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersLeave.php" class="MenuLink">Officers on Leave</a></td></tr>
	<tr><td valign="middle"><a href="rptLPRDates.php" class="MenuLink">LPR Dates of Officers</a></td></tr>
	<!--<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Promotion Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Sel. Grade Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Senior Scale Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptNoPDS.php" class="MenuLink">PDS Not Submitted</a></td></tr>-->
	<tr><td valign="middle">&nbsp;</td></tr>
<?php } // end of TopEdit?>


<?php if($_SESSION['TopMenu'] == "setup") { ?>
	<?php if($_SESSION['sessUserType'] == 1) { ?>
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">-</span></a>SETUP</td></tr>
	<tr><td valign="middle"><a href="setUsers.php" class="MenuLink">User Administration</a></td></tr>
	<tr><td valign="middle"><a href="setOffice.php" class="MenuLink">Offices of PWD</a></td></tr>
	<tr><td valign="middle"><a href="setPost.php" class="MenuLink">Posts of PWD</a></td></tr>
	<tr><td valign="middle"><a href="setDesignation.php" class="MenuLink">Designations</a></td></tr>
	<tr><td valign="middle"><a href="setBCSBatch.php" class="MenuLink">BCS Batches</a></td></tr>
	<tr><td valign="middle"><a href="setPayScale.php" class="MenuLink">PayScales</a></td></tr>
	<tr><td valign="middle"><a href="setDegree.php" class="MenuLink">Academic Degree</a></td></tr>
	<tr><td valign="middle"><a href="setSubject.php" class="MenuLink">Major Subjects</a></td></tr>
	<tr><td valign="middle"><a href="setInstitute.php" class="MenuLink">Create Institutes</a></td></tr>
	<tr><td valign="middle"><a href="setTrTopic.php" class="MenuLink">Training Topics</a></td></tr>
	<tr><td valign="middle"><a href="setTrSponsor.php" class="MenuLink">Training Sponsors</a></td></tr>
	<tr><td valign="middle"><a href="setAffiliation.php" class="MenuLink">Affiliations</a></td></tr>	
	<tr><td valign="middle"><a href="setLanguage.php" class="MenuLink">Language Names</a></td></tr>
	<tr><td valign="middle"><a href="setLeaveType.php" class="MenuLink">Leave Types</a></td></tr>
	<tr><td valign="middle"><a href="markClass1Retired.php" class="MenuLink">Mark Retired (Class 1)</a></td></tr>
	<tr><td valign="middle"><a href="markClass2Retired.php" class="MenuLink">Mark Retired (Class 2)</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
	<?php } ?>
<!-- Menu Seperator -->
	<?php if($_SESSION['sessUserType'] != 4) { ?>
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=edit" style="text-decoration:none"><span onclick="shiftMenu();" class="menu_arrow" title="Move to Top">^</span></a>PDS INFO. UPDATE</td></tr>
	<tr><td valign="middle"><a href="newEntry.php" class="MenuLink">Add New Employee</a></td></tr>
	<tr><td valign="middle"><a href="generalInfo.php" class="MenuLink">Personal Information</a></td></tr>
	<tr><td valign="middle"><a href="spouse.php" class="MenuLink">Spouse Info.</a></td></tr>
	<tr><td valign="middle"><a href="child.php" class="MenuLink">Children Info.</a></td></tr>
	<tr><td valign="middle"><a href="language.php" class="MenuLink">Language Skill</a></td></tr>
	<tr><td valign="middle"><a href="education.php" class="MenuLink">Educational Info.</a></td></tr>
	<tr><td valign="middle"><a href="foreignTravel.php" class="MenuLink">Foreign Travel Info.</a></td></tr>
	<tr><td valign="middle"><a href="training.php" class="MenuLink">Training Info.</a></td></tr>
	<tr><td valign="middle"><a href="serviceExam.php" class="MenuLink">Service Exam.</a></td></tr>
	<tr><td valign="middle"><a href="qualification.php" class="MenuLink">Affiliations</a></td></tr>
	<tr><td valign="middle"><a href="honours.php" class="MenuLink">Honours/Awards</a></td></tr>
	<tr><td valign="middle"><a href="publications.php" class="MenuLink">Publications</a></td></tr>
	<tr><td valign="middle"><a href="otherServices.php" class="MenuLink">Previous Services</a></td></tr>
	<tr><td valign="middle"><a href="serviceInfo.php" class="MenuLink">Official Information</a></td></tr>
	<tr><td valign="middle"><a href="promotion.php" class="MenuLink">Promotion Particulars</a></td></tr>
	<tr><td valign="middle"><a href="disciplinaryActions.php" class="MenuLink">Disciplinary Actions</a></td></tr>
	<tr><td valign="middle"><a href="acrHistory.php" class="MenuLink">ACR History</a></td></tr>
	<tr><td valign="middle"><a href="leave.php" class="MenuLink">Leave History</a></td></tr>
	<tr><td valign="middle"><a href="posting.php" class="MenuLink">Posting</a></td></tr>
	<tr><td valign="middle"><a href="lien.php" class="MenuLink">Lien Info.</a></td></tr>
	<tr><td valign="middle"><a href="currentStatus.php" class="MenuLink">Job Status</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
	<?php } ?>



<!-- Menu Seperator -->
	<tr class="MenuCap"><td valign="middle"><a href="<?php echo $_SERVER['PHP_SELF'];?>?m=report" style="text-decoration:none"><span onclick="shiftMenu('R');" class="menu_arrow" title="Move to Top">^</span></a>REPORTS</td></tr>

	<tr><td valign="middle"><a href="rptsearchPersonnel.php" class="MenuLink">PDS Printing</a></td></tr>
	<tr><td valign="middle"><a href="rptFindOfficers.php" class="MenuLink">Search Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptFirstClassOfficer.php" class="MenuLink">Class 1 Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptSecondClassOfficer.php" class="MenuLink">Class 2 Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptPostings.php" class="MenuLink">Current Postings</a></td></tr>	
	<tr><td valign="middle"><a href="rptListOfVacantPost.php" class="MenuLink">List of Vacant Posts</a></td></tr>
	<tr><td valign="middle"><a href="rptDeputedOfficers.php" class="MenuLink">Officers in Deputation</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersInLien.php" class="MenuLink">Officers on Lien</a></td></tr>
	<tr><td valign="middle"><a href="rptReserveOfficers.php" class="MenuLink">Officers in Reserve</a></td></tr>
	<tr><td valign="middle"><a href="rptForeignOfficers.php" class="MenuLink">Officers in Foreign Countries</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersLeave.php" class="MenuLink">Officers on Leave</a></td></tr>
	<tr><td valign="middle"><a href="rptLPRDates.php" class="MenuLink">LPR Dates of Officers</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Promotion Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Sel. Grade Eligibility</a></td></tr>
	<tr><td valign="middle"><a href="rptPromotionSearch.php" class="MenuLink">Senior Scale Eligibility</a></td></tr>
	<tr><td valign="middle">&nbsp;</td></tr>
<?php } } } } }?>

<!--Common
<tr class="MenuCap"><td valign="middle">Utility</td></tr>
	<tr><td valign="middle"><a href="rptNoPDS.php" class="MenuLink">PDS Not Submitted</a></td></tr>
	<tr><td valign="middle"><a href="rptOfficersNoPosting.php" class="MenuLink">Officers Not Posted</a></td></tr>-->
</table>
