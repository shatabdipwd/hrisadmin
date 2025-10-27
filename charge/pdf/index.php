 <?php include_once("../conn.php");?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>দায়িত্ব হস্তান্তর ও গ্রহণ</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Kalpurush:wght@400;700&display=swap">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="gov-info">
                <p>গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</p>
                <p>প্রধান প্রকৌশলীর কার্যালয়</p>
                <p>গণপূর্ত অধিদপ্তর</p>
                <p>উদ্দয়ন শাখা-৪</p>
                <p>(www.pwd.gov.bd)</p>
            </div>
            <div class="header-details">
                <p class="memo-no">স্মারক নং-২৮.৩৬.০০০০.১১৩.৪১(সাধারণ)/২০২১/৭০৬</p>
                <p class="date">তারিখঃ ১০/০৫/২০২৫</p>
            </div>
        </header>

        <main class="main-content">
            <h1 class="title">"দায়িত্ব হস্তান্তর ও গ্রহণ"</h1>

            <p class="intro-text">
                প্রধান প্রকৌশলী, গণপূর্ত অধিদপ্তর, ঢাকা স্মারক নং-২৪.৩৬.০০০০.১১৫.২৯.১৪-১০৭৬ তারিখ   ০২/০১/২০২৫ মোতাবেক আমরা নিম্নস্বাক্ষরকারী কর্মকর্তারা অদ্য ১০/০৫/২০২৫ তারিখ (অপরাহ্ন) নিম্নোক্ত প্রকৌশলী (উন্নয়ন) এর দায়িত্বভার হস্তান্তর ও গ্রহণ করলাম।
            </p>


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
            <div class="signatures">
                <div class="signature-block">
                    <p class="role-title">দায়িত্ব হস্তান্তরকারী কর্মকর্তা</p>
                    <div class="signature-line"></div>
                    <p class="name">(<?php echo $row_given['FullNameBn'];?>)</p>
                    <p class="position"><?php echo $row_given['DesignationNameBn'] ."<br>". $row_given['OfficeNameBn']; ?></p>
                    <!--<p class="address">গণপূর্ত অধিদপ্তর, ঢাকা।</p>-->
                </div>
                <div class="signature-block">
                    <p class="role-title">দায়িত্ব গ্রহণকারী কর্মকর্তা</p>
                    <div class="signature-line"></div>
                    <p class="name">(<?php echo $row_taken['FullNameBn'];?>)</p>
                    <p class="position"><?php echo $row_taken['DesignationNameBn'];?> </p>
                    <p class="address"><?php echo $row_given['OfficeNameBn'];?></p>
                </div>
            </div>

            <div class="memo-details">
                <p class="memo-no">স্মারক নং-২৫.৩৬.০০০০.১১৩.৪১(সাধারণ)/২০২১/(২২)</p>
                <p class="date">তারিখঃ ১০/০৫/২০২৫</p>
            </div>
            <p class="note">অনুলিপি সদয় অবগতি ও প্রয়োজনীয় ব্যবস্থা গ্রহণের জন্য প্রেরণ করা হ'ল:</p>

            <ol class="recipient-list">
                <li>প্রধান প্রকৌশলী, গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>অতিরিক্ত প্রধান প্রকৌশলী (সংস্থাপন)/(পরিচর্যা), গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>তত্ত্বাবধায়ক প্রকৌশলী (উন্নয়ন), গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>তত্ত্বাবধায়ক প্রকৌশলী (সংস্থাপন)/(মেরামত)/(নির্দৃষ্টি), গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>নির্বাহী প্রকৌশলী (সংস্থাপন)/(সামগ্রী)/(এইচএস)/গণপূর্ত ই/এম এন্ড আই বিভাগ-১/গণপূর্ত প্রকল্প বিভাগ-১/৪, গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>জনাব সাইফুল ইসলাম, নির্বাহী প্রকৌশলী (এইচএস), গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>জনাব মুহাম্মাদ জিয়াউর রহমান সিদ্দিকী, নির্বাহী প্রকৌশলী (হিসাব), গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>প্রধান হিসাব রক্ষক কর্মকর্তা, গৃহায়ন ও গণপূর্ত মন্ত্রণালয়, ৪২ ১৫২ তোপখানা রোড, সেগুনবাগিচা, ঢাকা।</li>
                <li>তত্ত্বাবধায়ক ................. শাখা, গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>হিসাব রক্ষক, পেনশন শাখা, প্রধান প্রকৌশলীর দপ্তর, গণপূর্ত অধিদপ্তর, পূর্ত ভবন, ঢাকা।</li>
                <li>গার্ড ফাইল।</li>
            </ol>
        </main>

        <footer class="footer">
            <div class="signature-block">
                <p class="name">(<?php echo $row_taken['FullNameBn'];?>)</p>
                <p class="position"><?php echo $row_taken['DesignationNameBn'];?></p>
                <p class="address"><?php echo $row_given['OfficeNameBn'];?></p>
            </div>
        </footer>
    </div>
</body>
</html>