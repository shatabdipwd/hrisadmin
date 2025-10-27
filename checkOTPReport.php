<?php
session_start();
include_once("common/connection.php");

if(isset($_POST['SetPasswordbtnSubmit'])) {
    $UserName = $_SESSION['sessUserName'];
	$txtPassword = $_POST['txtPassword'];
	$update_status = mysqli_query($conn, "UPDATE secuser SET UserPassword=md5($txtPassword) WHERE UserName='$UserName'");
}
	?>

<!doctype html>
<html lang="en">
        <head>
            <!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
            <title>HRIS :: Public Works Department (PWD)</title>
          
           
            <!--Bootsrap 4 CDN-->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
            
            <!--Fontawesome CDN-->
            <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
        
            <!--Custom styles-->
            <link rel="stylesheet" type="text/css" href="common/login.css">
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
        <div class="container">
            
            <div class="d-flex justify-content-center h-100">
                <div class="card">
                    <div class="card-header">
                       <h3 class="text-center">Admin Panel</h3>
                       
                    </div>
                    <div class="card-body">
                       <form name="frmLogin" action="VerifyOTP.php" method="post" onSubmit="return checkEmpty();">
                       
                       <div class="input-group form-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
<input type="text" name="txtUserName" border="1" value="<?php echo $_SESSION['SecUserName'];?>" class="form-control" title="Enter User Name" required disabled>
                                
                            </div>
                            
                        <!--<div class="input-group form-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        </div>
                        <input  type="password" name="txtPassword" class="form-control" title="Enter Password" placeholder="Enter Password" required>
                        </div> -->
                            
                            
                <div class="input-group form-group">
                <div class="input-group-prepend">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                </div>
                <input type="text" name="txtOTP" border="1" title="Enter One Time Password (OTP)" class="form-control" placeholder="Enter One Time Password (OTP)" required>
                
                </div>
                            
                            
                    <Span style="color:#fff;"> Please Enter One Time Password (OTP) here that was send to your mobile. </Span>      
                            
                            
                            
                            
                            <div class="form-group mt-4">
                            
                            <input type="submit" name="btnSubmit" value="Verify Now" title="Click to Sign In" class="btn btn-lg btn-block float-right login_btn" /> 
                            
                               
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-center links">
                           Designed & Developed by Shell Technologies
                        </div>
                        <!-- <div class="d-flex justify-content-center">
                            <a href="#">Forgot your password?</a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
       
        </body>
        </html>