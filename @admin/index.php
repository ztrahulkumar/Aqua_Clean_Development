<?php
include('../includes/config.php');
session_start();

if($_SESSION['ad_id']!=''){
    header("location:".$site_url."admin/dashboard.php");
    exit;
 }
if(isset($_POST['login'])){
	$email = $_POST['email'];
	$password = md5($_POST['password']);
$select=mysqli_query($conn,"SELECT * FROM admin WHERE username='".$email."' and password='".$password."'");

$total=mysqli_num_rows($select);
if (empty($_SESSION['captcha_code']) || strcasecmp($_SESSION['captcha_code'], $_POST['captcha_code']) != 0) {
    $msg = "<span style='color:red'>The Validation code does not match!</span>"; // Captcha verification is incorrect.		
    } else {
        //echo $total.'/ppp'; die;
        if ($total == 1) {
            $fetch = mysqli_fetch_array($select);
            $_SESSION['ad_id'] = $fetch['id'];
            header('location: dashboard.php');
        } else {
            $_SESSION['msg'] = '<div class="alert alert-danger" role="alert">Username/Password is incorrect!</div>';
        }
    }	
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Login</title>
    <?php include_once('style.php');?>
    <style>
        body{
            background-image:url('img/login-banner-img.jpg');
            background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    background: #2A7B9B;
background: linear-gradient(90deg, rgba(42, 123, 155, 0.93) 0%, rgba(87, 199, 133, 0.89) 50%, rgba(237, 221, 83, 0.87) 100%);
        }
    </style>
     <script type='text/javascript'>
    function refreshCaptcha() {
        var img = document.images['captchaimg'];
        img.src = img.src.substring(0, img.src.lastIndexOf("?")) + "?rand=" + Math.random() * 1000;
    }
    </script>
</head>

<body>
    <div class="container-full position-relative d-flex p-0">
        <!-- Sign In Start -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <form method="POST">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4 mx-auto">
                    <div class="bg-light rounded p-4 p-sm-5 my-4 mx-3">
                    <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <a href="<?php echo $site_url;?>admin" >
                                <img src="<?php echo $site_url;?>admin/img/auxai-logo.png" width="170" class="img-fluid" alt="logo">
                            </a>
                            <h3>Sign In</h3>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="email" class="form-control" required>
                            <label for="floatingInput">Username</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <label for="floatingPassword">Password</label>
                        </div>
                        <!-- captcha -->
                        <?php if (isset($msg)) { ?>                            
                                <p><?php echo $msg; ?></p>                            
                            <?php } ?>
                            <div>
                                <p> Validation code:</p>
                                <p><img src="captcha.php?rand=<?php echo rand(); ?>" id='captchaimg'><br>
                                    <label for='message'>Enter the above code here :</label>
                                    <br>
                                    <input id="captcha_code" name="captcha_code" type="text">
                                    <br>
                                    Can't read the image? click <a href='javascript: refreshCaptcha();'>here</a> to
                                    refresh.
                                </p>
                            </div>
                            <!-- captcha end -->
                        
                        <input type="submit" class="btn btn-primary py-3 w-100 mb-4" name="login" value="Submit">
                    </div>
                </div>
                </form>
            </div>
        </div>
        <!-- Sign In End -->
    </div>
    <!-- main Container End -->
    <?php include_once('scripts.php')?>

</body>

</html>