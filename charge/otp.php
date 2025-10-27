<?php
  /* $url        = "https://smsplus.sslwireless.com/api/v3/send-sms";
   $sid        = "PWDNONAPI";
   $api_token  = "pnij27vt-wixyw8qu-a4rwdexc-kqvpgude-tt32mdiv"; */

   // SMS data
   $from_otp   = rand(1000, 9999);
   $msisdn     = "01670012704";
   $message    = "Your transfer verification code is ". $from_otp;

   // Prepare post data
   $data = [
      "api_token" => $api_token,
      "sid"       => $sid,
      "csms_id"   => uniqid(),
      "sms"       => $message,
      "msisdn"    => $msisdn
   ];

   // cURL init
   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, $url);
   curl_setopt($ch, CURLOPT_POST, 1);
   curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_HTTPHEADER, [
      'Content-Type: application/json'
   ]);

   $response = curl_exec($ch);
   curl_close($ch);


   $to_otp     = rand(1000, 9999);
   $msisdn1    = "01326881535";
   $message1   = "Your transfer verification code is ". $to_otp;

   // Prepare post data
   $data1 = [
      "api_token" => $api_token,
      "sid"       => $sid,
      "csms_id"   => uniqid(),
      "sms"       => $message1,
      "msisdn"    => $msisdn1
   ];

   // cURL init
   $ch1 = curl_init();
   curl_setopt($ch1, CURLOPT_URL, $url);
   curl_setopt($ch1, CURLOPT_POST, 1);
   curl_setopt($ch1, CURLOPT_POSTFIELDS, json_encode($data1));
   curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch1, CURLOPT_HTTPHEADER, [
      'Content-Type: application/json'
   ]);

   $response = curl_exec($ch1);
   curl_close($ch1);


   date_default_timezone_set('Asia/Dhaka');
   $datetime               = date('Y-m-d H:i:s');
   $newTime                = date("Y-m-d H:i:s", strtotime($datetime . " +3 minutes"));
   $transfer_status_id     = mysqli_real_escape_string($dblink, $row_given['id']);
   $from_otp               = mysqli_real_escape_string($dblink, $from_otp);
   $to_otp                 = mysqli_real_escape_string($dblink, $to_otp);
   $expire_date            = mysqli_real_escape_string($dblink, $newTime);
    
   $query   = "INSERT INTO otps (transfer_status_id, from_otp, to_otp, expire_date) VALUES ('$transfer_status_id', '$from_otp', '$to_otp', '$expire_date')";
   $result  = mysqli_query($dblink, $query);

?>