<!doctype html>
<html lang="en">
        <head>
            <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
            <title>HRIS :: Public Works Department (PWD)</title>
          
           <!--Bootsrap 4 CDN-->
            <link rel="stylesheet" href="css/bootstrap.min.css" crossorigin="anonymous">
            
            <!--Fontawesome CDN-->
            <link rel="stylesheet" href="css/all.css" crossorigin="anonymous">
            
        
            <!--Custom styles-->
            <link rel="stylesheet" type="text/css" href="common/home_page.css">
        </head>
        <body>
        
        <div class="Header row">
            <div class="col-md-1 img">
            <img src="common/gvt.png" alt="">
            </div>
            <div class="col-md-11">
                 <h5 class="mb-0">Human Resource Infomation</h5>
                 <p class="mt-0 mb-0">(Employee Database)</p> 
                 <h6 class="mb-0">Public Works Department</h6>
                 <p class="mt-0 mb-1">Government of the People's Republic of Bangladesh</p> 
                </div>
         </div>
         
         <br>
         
         	<div class="button1">
                 <a href="indexReportViewer.php" class="btn btn-success btn-lg active" role="button" aria-pressed="true"> &nbsp;&nbsp;Login in AS Report Viewer (External)&nbsp;&nbsp;</a>
             </div>
             
             
         
             <div class="button2 mt-4">
                 <a href="indexAdmin.php" class="btn btn-success btn-lg active" role="button" aria-pressed="true">Login For Updating Employee Database</a>
             </div>
             <div class="button2 mt-4">
                 <a href="indexPersonal.php" class="btn btn-success btn-lg active" role="button" aria-pressed="true">Login For Updating Personal Information</a>
             </div>
             
             <div style="text-align:center;"> <?php if($_GET['err']) {
		if($_GET['err']=='errorpass') {
		echo "<div style='width:55%; color:red; font-weight:bold; margin-top:20px; text-align:justify; margin-left:25%;'>Your National ID is not in our database Or Your password is incorrect. Please send a mail to ee_mis3@pwd.gov.bd & programmer@pwd.gov.bd with your name, designation, posting, date of birth and National ID No.</div>"; }
		else  {
		echo "Your Login information is incorrect. Please Contact Executive Engineer, PWD MIS Division-2";
		}
		 } 
		 else {
		 echo "<div style='width:55%; color:red; font-weight:bold; margin-top:20px; text-align:justify; margin-left:25%;'>For resetting password Please Send a mail to programmer@pwd.gov.bd with following information: Name, Designation, Posting, NID, Date of Birth, BCS Batch. </div>";
		 
		 echo "<div style='width:55%; color:red; font-weight:bold; margin-top:20px; text-align:justify; margin-left:25%;'>Any Other Query 01670012704 (Whatsapp). </div>";
		 }
		 
		 
		 ?></div>  
             <footer class="page-footer">
                <p class="mb-0">Design & Developed By Shell Technologies</p>
            </footer>     
        
        </body>
        </html>