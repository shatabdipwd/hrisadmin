<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <title>Handover-Takeover</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Centered Container */
    .container {
      display: grid;
      grid-template-columns: repeat(3, auto);
      gap: 15px;
      padding: 20px;
      /*background: #fff;*/
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      max-width: 850px;
      width: 100%;
      justify-content: center;
    }

    .card {
      padding: 15px 20px;
      border-radius: 8px;
      text-align: center;
      line-height: 1.5;
      font-size: 14px;
      width: 320px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .handover {
      background: #8BC34A;
      color: #000;
    }

    .takeover {
      background: #FFAB91;
      color: #000;
    }

    .card h3 {
      font-size: 16px;
      margin-bottom: 8px;
      border-bottom: 1px solid rgba(0,0,0,0.4);
      padding-bottom: 4px;
    }

    .btn {
      background: #26A69A;
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: 10px 18px;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
      align-self: center;
      height: fit-content;
    }

    .btn:hover {
      background: #1e8e81;
    }
  </style>
</head>
<body>

   <?php include_once("conn.php");?>

   <?php
      $query_given   = "SELECT 
                     transfer_status.*,
                     hrpersonnel.FullName,
                     hrpersonnel.FullNameBn,
                     hrpersonnel.EmpID,
                     hrpersonnel.PhoneMobile,
                     hrtpost.PEmail,
					 hrtpost.PostID,
                     hrtdesignation.DesignationName,
                     hrtdesignation.DesignationNameBn,
                     hrtoffice.OfficeName,
                     hrtoffice.OfficeNameBn
                     FROM transfer_status
                     JOIN hrpersonnel ON transfer_status.employee_id = hrpersonnel.EmpID
                     LEFT JOIN hrtpost ON hrpersonnel.EmpID = hrtpost.EmpID
                     LEFT JOIN hrtdesignation ON hrtpost.DesignationID = hrtdesignation.DesignationID
                     LEFT JOIN hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
                     WHERE transfer_status.employee_id = 2355
                     AND transfer_status.status = 0
                     AND transfer_status.type = 1";

      $result_given  = mysqli_query($dblink, $query_given);
      $row_given     = mysqli_fetch_assoc($result_given);
	  
	  /*জিনি দায়িত্ব হস্তান্তর করবেন তার পদ বের করা হচেছ*/
	  $PostID=$row_given['PostID'];

    $query_taken   = "SELECT 
                     transfer_status.*,
                     hrpersonnel.FullName,
                     hrpersonnel.FullNameBn,
                     hrpersonnel.EmpID,
                     hrpersonnel.PhoneMobile,
                     hrtpost.PEmail,
                     hrtdesignation.DesignationName,
                     hrtdesignation.DesignationNameBn,
                     hrtoffice.OfficeName,
                     hrtoffice.OfficeNameBn
                     FROM transfer_status
                     JOIN hrpersonnel ON transfer_status.employee_id = hrpersonnel.EmpID
                     LEFT JOIN hrtpost ON hrpersonnel.EmpID = hrtpost.EmpID
                     LEFT JOIN hrtdesignation ON hrtpost.DesignationID = hrtdesignation.DesignationID
                     LEFT JOIN hrtoffice ON hrtpost.OfficeID = hrtoffice.OfficeID
                     WHERE transfer_status.posting_id =". $PostID."
                     AND transfer_status.status = 0
                     AND transfer_status.type = 2";

      $result_taken  = mysqli_query($dblink, $query_taken);
      $row_taken     = mysqli_fetch_assoc($result_taken);


      // if(!$result){
      //    die("Query Error: " . mysqli_error($dblink));
      // }

      // while($row){
      //     echo "<pre>";
      //     print_r($row);
      //     echo "</pre>";
      //     break;
      // }
      ?>


   <form action="index.php" method="get">
      <?php if(!empty($row_given)): ?>
         
         <?php if(isset($_GET['otp'])): ?>
            <div class="container">
               <h5>4 digit code has been sent to both registered number</h5>
            </div>
         <?php endif; ?>
         
         <?php if(isset($_GET['from_otp']) && isset($_GET['to_otp'])): 
		 
		 header("Location: pdf/index.php");
         
          endif; ?>
         
         
         
         

         <div class="container">
            <div class="card handover">
               <h3>দায়িত্ব হস্তান্তর করবেন</h3>
               <p>
                 <?php echo $row_given['FullNameBn'] != null ? $row_given['FullNameBn'] : $row_given['FullName']; ?> <br>
                 <?php echo $row_given['DesignationNameBn'] != null ? $row_given['DesignationNameBn'] : $row_given['DesignationName']; ?> <br>
                 <?php echo $row_given['OfficeNameBn'] != null ? $row_given['OfficeNameBn'] : $row_given['OfficeName']; ?>
               </p>

               <?php if(isset($_GET['otp'])): ?>
                  <input style="padding: 10px" type="text" name="from_otp" placeholder="Enter OTP">
               <?php endif; ?>
            </div>

            <div class="card takeover">
               <h3>দায়িত্ব গ্রহণ করবেন</h3>
               <p>
                 <?php echo $row_taken['FullNameBn'] != null ? $row_taken['FullNameBn'] : $row_taken['FullName']; ?> <br>
                 <?php echo $row_taken['DesignationNameBn'] != null ? $row_taken['DesignationNameBn'] : $row_taken['DesignationName']; ?> <br>
                 <?php echo $row_taken['OfficeNameBn'] != null ? $row_taken['OfficeNameBn'] : $row_taken['OfficeName']; ?>
               </p>

               <?php if(isset($_GET['otp'])): ?>
                  <input style="padding: 10px" type="text" name="to_otp" placeholder="Enter OTP">
               <?php endif; ?>
            </div>

            <?php if(!isset($_GET['otp'])): ?>
               <input type="hidden" name="otp" value="1">
               <button type="submit" class="btn">ওটিপি ভেরিফাই করুন</button>
            <?php endif; ?>

            <?php if(isset($_GET['otp'])): ?>
               <?php include_once("otp.php"); ?>

              <button type="submit" class="btn">দায়িত্ব হস্তান্তর সম্পন্ন করুন</button>
            <?php endif; ?>
         </div>
      <?php endif; ?>
   </form>

   <script>
      // পুরো পেজে right click বন্ধ
      document.addEventListener("contextmenu", function(e){
         e.preventDefault();
         alert("Please don not reload the page until the process has been completed!");
      });
  </script>
</body>
</html>
