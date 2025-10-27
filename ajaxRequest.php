<?php
  include_once("common/connection.php");
  
  if(isset($_POST['DegreeID'])){
  	
	  $sql	= "SELECT * FROM hrtdegree WHERE DegreeID=".$_POST['DegreeID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['DegreeID']."#!#".$rs['DegreeName'];

  }
  elseif(isset($_POST['BatchID'])){
  	
	  $sql	= "SELECT * FROM hrtbcsbatch WHERE BatchID=".$_POST['BatchID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['BatchID']."#!#".$rs['BatchName'];

  }
  elseif(isset($_POST['TopicID'])){
  	
	  $sql	= "SELECT * FROM hrttrainingtopic WHERE TrainingTopicID=".$_POST['TopicID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['TrainingTopicID']."#!#".$rs['TrainingTopicName'];

  }
  elseif(isset($_POST['SponsorID'])){
  	
	  $sql	= "SELECT * FROM hrttrainingsponsor WHERE SponsorID=".$_POST['SponsorID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['SponsorID']."#!#".$rs['SponsorName'];

  }
  elseif(isset($_POST['AffiliationID'])){
  	
	  $sql	= "SELECT * FROM hrtaffiliation WHERE AffiliationID=".$_POST['AffiliationID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['AffiliationID']."#!#".$rs['AffiliationName'];

  }
  elseif(isset($_POST['DesignationID'])){
  	
	  $sql	= "SELECT * FROM hrtdesignation WHERE DesignationID=".$_POST['DesignationID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['DesignationID']."#!#".$rs['DesignationName'];
  }
  elseif(isset($_POST['LanguageID'])){
  	
	  $sql	= "SELECT * FROM hrtlanguage WHERE LanguageID=".$_POST['LanguageID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['LanguageID']."#!#".$rs['LanguageName'];

  }
  elseif(isset($_POST['LeaveTypeID'])){
  	
	  $sql	= "SELECT * FROM hrtleavetype WHERE LeaveTypeID=".$_POST['LeaveTypeID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['LeaveTypeID']."#!#".$rs['LeaveName'];

  }
  elseif(isset($_POST['SubjectID'])){
  	
	  $sql	= "SELECT * FROM hrtsubject WHERE SubjectID=".$_POST['SubjectID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['SubjectID']."#!#".$rs['SubjectName'];

  }
  elseif(isset($_POST['InstituteID'])){
  	
	  $sql	= "SELECT * FROM hrtinstitute WHERE InstituteID=".$_POST['InstituteID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['InstituteID']."#!#".$rs['InstituteName']."#!#".$rs['Address'];

  }
  elseif(isset($_POST['PayScaleID'])){
  	
	  $sql	= "SELECT * FROM hrtpayscale WHERE PayScaleID=".$_POST['PayScaleID'];
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	   echo $rs['PayScaleID']."#!#".$rs['PayScaleName'];

  }
  elseif(isset($_POST['UserName'])){
  	
	  $sql	= "SELECT * FROM secuser WHERE UserName='".$_POST['UserName']."'";
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['UserName']."#!#".$rs['UserType']."#!#".$rs['OfficeID'];
  }
  
  elseif(isset($_POST['CodeNo'])){
	  $sql	= "SELECT * FROM tbl_code WHERE CodeNo='".$_POST['CodeNo']."'";
	  $result = mysqli_query($conn, $sql);

	  $rs = mysqli_fetch_array($result);
	  echo $rs['CodeNo']."#!#".$rs['CodeName']."#!#".$rs['CodeNoBN']."#!#".$rs['CodeNameBN'];
  }



?>