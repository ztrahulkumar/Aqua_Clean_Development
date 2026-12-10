<?php
require_once __DIR__. '/../includes/config.php'; 
   session_start();
   
   if(session_destroy()) {
      unset($_SESSION['id']);
      header("location:".$site_url."admin");
   }
?>