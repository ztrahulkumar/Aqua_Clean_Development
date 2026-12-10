<?php 
error_reporting(0);
define("DB_USERNAME", "root");
define("DB_PASS", "Mildain@123!");
define("DB_HOST", "localhost");
define("DB_NAME", "aqua");

$site_url = 'http://103.127.29.123/aqua/';
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASS, DB_NAME);

//$thank_url='http://103.127.29.123/newmda/thankyou';
//$sender_email = 'amit.mildain@gmail.com';
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
session_start();
$date = date('Y-m-d H:i:s');
?>