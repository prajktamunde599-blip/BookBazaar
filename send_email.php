<?php
//print_r($_POST);
//includes and session  start here
//validate that request parameters are set
if ( isset($_POST)) {
  //getters
//$data = $_POST["data"];

  $email = $_POST['email'];
    $name = $_POST['name'];
    $subject = $_POST['subject'];
   
$toEmail = 'example@example.com';

                // Sender
                $from = $email;
                $fromName = 'Enquiry Form';
                
                // Subject
                $emailSubject =  $subject;
                 $htmlContent = '<h2>Enquiry Request</h2>
                    <p><b>Name:</b> '.$name.'</p>
                    <p><b>Email:</b> '.$email.'</p>';
                
                // Header for sender info
                $headers = "From: $fromName"." <".$from.">";
                  // Set content-type header for sending HTML email
                    $headers .= "\r\n". "MIME-Version: 1.0";
                    $headers .= "\r\n". "Content-type:text/html;charset=UTF-8";

                      
if (mail($toEmail, $emailSubject, $htmlContent, $headers)) {
    echo json_encode(array('status' => 'success'));
} else {
  echo json_encode(array('status' => 'error'));
}
    // database insert  here..
    //return a json object
   
}

    ?>