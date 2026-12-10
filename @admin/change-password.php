<?php include('header.php'); ?>
<?php
session_start();
include('includes/connection.php');
$id=$_SESSION['ad_id'];
if($id==''){
    header("location:".$site_url."admin");
    exit;
 }

 if(isset($_POST['change_pass'])){
    if($id!=''){
        if($_POST['new_pass']==$_POST['cnf_pass']){
            $Qry = mysqli_query($conn,"update admin set password='".md5($_POST['new_pass'])."' where id='".$id."'");
            if($Qry){
                $_SESSION['msg'] = '<div class="alert alert-success"><strong>Success!</strong> Password updated successfully! </div>';
            }else{
                $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Something went wrong. Try again! </div>';
            }
        }else{
            $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> Confirm Password not matched. Try again! </div>';
        }
    }else{
        $_SESSION['msg'] = '<div class="alert alert-danger"><strong>Warning!</strong> pppp Something went wrong. Try again! </div>';
    }
}
?>


            <!-- Blog Start -->
            <div class="container-fluid pt-4 px-4" style="min-height: 600px;">
                <div class="row rounded justify-content-center mx-0">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-8 border p-4 mb-4 bg-light">
                        <h4><strong>Change Password</strong> </h4><br>
                        <div class="row msg"><?php echo $_SESSION['msg'];?></div>
                        <form method="post" name="change_password_form" id="chage_pass" autocomplete="off">
                            <div class="form-group mb-3">
                                <label for="new_pass">New Password:</label> <span class="error_new_pass" style="color: red;"></span>
                                <input required type="password" maxlength="16" name="new_pass" class="form-control" id="new_pass">
                            </div>
                            <div class="form-group mb-3">
                                <label for="cnf_pass">Confirm Password:</label> <span class="error_cnf_pass" style="color: red;"></span><span class="text-green match_cnf_pass"></span>
                                <input required type="password" maxlength="16" name="cnf_pass" class="form-control pass" id="cnf_pass">
                            </div>
                            <ul>
                                <li style="font-size: small; font-style: italic;">Password must contain at least 8-16 characters.</li>
                                <li style="font-size: small; font-style: italic;">one lowercase letter, one uppercase letter.</li>
                                <li style="font-size: small; font-style: italic;">one digit and one special character.</li>
                            </ul>
                            <br>
                            <div class="form-group">
                                <input type="submit" name="change_pass" class="btn btn-primary" value="Update" id="change_pass">
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-2"></div>
                </div>
            </div>
            <!-- Blog End -->

            <!-- footer Start -->
            <?php include_once('footer.php')?>
            