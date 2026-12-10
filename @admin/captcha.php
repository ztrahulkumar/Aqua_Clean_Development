<?php
	session_start();
	include("./phptextclass.php");	
	
	/*create class object*/
	$phptextObj = new phptextClass();	
	/*phptext function to genrate image with text*/
	header('Content-type:image/jpg');
	//$phptextObj->phpcaptcha('#162453','#fff',120,40,10,25);	
	$phptextObj->phpcaptcha('#f70a2e','#fff',120,40,10,25);
 ?>