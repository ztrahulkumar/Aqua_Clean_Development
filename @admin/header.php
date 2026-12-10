<?php
include('../includes/config.php');
session_start();
$id = $_SESSION['ad_id'];
if ($id == '') {
    header("location:" . $site_url . "admin");
    exit;
}

$QryAdmin = mysqli_query($conn,"select * from admin where id='".$id."'");
$DataAdmin = mysqli_fetch_array($QryAdmin);
$role = trim($DataAdmin['role']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard <?php echo $_SESSION['st_id'];?></title>
    <?php include_once('style.php') ?>
</head>

<body>
    <div class="container-full position-relative bg-white d-flex p-0">

        <!-- sidebar Start -->
        <?php include_once('sideheader.php') ?>
        <!-- sidebar end -->

        <!-- Content Start -->
        <div class="content">

            <!-- Navbar Start -->
            <?php include_once('navbar.php') ?>
            <!-- Navbar end -->