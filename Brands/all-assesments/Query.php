<?php
// Add CORS headers for cross-origin requests
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Set content type to JSON
header('Content-Type: application/json');

// Prevent PHP errors from breaking JSON output
error_reporting(0);
ini_set('display_errors', 0);

// Collect and sanitize inputs
$name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8') : '';
$email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone']), ENT_QUOTES, 'UTF-8') : '';
$message_field = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';

// Build your HTML email message
$emailMessage = '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta name="robots" content="noindex">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Dissertation Help Centre</title>
</head>
<body>
  <table cellpadding="0" cellspacing="0" width="650" align="center">
    <tr>
      <td>
        <table cellpadding="0" style="background: #f6f6f6;" cellspacing="0" width="100%" align="center">
          <tbody>
            <tr>
              <td height="40">&nbsp;</td>
            </tr>
            <tr align="center">
              <td>
                <img align="middle" src="LOGO" width="250" alt="logo" />  
              </td>
            </tr>
            <tr>
              <td height="40">&nbsp;</td>
            </tr>
          </tbody>
        </table>
        
        <table cellpadding="0" cellspacing="0" width="100%" align="center">
          <tr>
            <td height="10">&nbsp;</td>
          </tr>
        </table>
        
        <table cellpadding="0" cellspacing="0" width="100%" align="center">
          <tr bgcolor="#8dc53e">
            <td height="20" colspan="2">&nbsp;</td>
          </tr>
          <tr bgcolor="#8dc53e">
            <td width="10">&nbsp;</td>
            <td height="30" style="color:#fff; font-size:15px; font-family:Arial, Helvetica, sans-serif;">
              A new inquiry request has been received with the following details.
            </td>
          </tr>
          <tr bgcolor="#8dc53e">
            <td height="20" colspan="2">&nbsp;</td>
          </tr>
        </table>
        
        <table width="100%" cellspacing="8" cellpadding="12" align="center" style="border:1px solid #e8e6e6;">
          <tr>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              Full Name:
            </td>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              ' . $name . '
            </td>
          </tr>
          <tr>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              Email:
            </td>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              ' . $email . '
            </td>
          </tr>
          <tr>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              Telephone:
            </td>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              ' . $phone . '
            </td>
          </tr>
          <tr>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              Message:
            </td>
            <td style="background-color:#f4f3f3; color:#666666; font-family:Arial, Helvetica, sans-serif; font-size:13px; font-weight:bold;">
              ' . $message_field . '
            </td>
          </tr>
        </table>
        
        <table>
          <tr>
            <td height="10" style="line-height:9px">&nbsp;</td>
          </tr>
        </table>
        
        <table cellpadding="0" align="center" cellspacing="0" height="30" width="100%">
          <tr>
            <td align="center" style="background:#8dc53e; color:#fff; font-size:12px; line-height:9px; font-family:Arial, Helvetica, sans-serif;">
              Copyright © 2025 Dissertation Help Centre - All Rights Reserved.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
';

// Set mail parameters
$to = "atifproviotech@gmail.com,info@abc.com";
$subject = "Contact Form";
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= 'From: <info@dissertationhelpcentre.co.uk>' . "\r\n";

// Attempt to send the email
$response = array();
if (mail($to, $subject, $emailMessage, $headers)) {
  // On success, send a JSON response with a redirect URL
  $response['response'] = true;
  $response['message'] = 'Email sent successfully.';
  $response['redirect'] = '/thank-you/';
  echo json_encode($response);
  exit;
} else {
  // On failure, send a JSON response with an error message
  $response['response'] = false;
  $response['message'] = 'Failed to send email. Please try again later.';
  echo json_encode($response);
  exit;
}
