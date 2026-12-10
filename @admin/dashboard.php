<?php include('header.php'); ?>

<!-- Content Start -->
<div class="container-fluid pt-4 px-4" style="min-height:600px">
    <div class="row g-4">
        <!-- <div class="col-sm-6 col-xl-4">
            <a href="<?php echo $site_url;?>admin/faculty-list.php/">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-users fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Faculty</b></p>
                        <h5 class="mb-0"><?php $QryU = mysqli_query($conn, "select id from users where status=0 and role='faculty'");
                                            echo '(' . mysqli_num_rows($QryU) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4">
            <a href="<?php echo $site_url;?>admin/students-list.php/">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-users fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Learners</b></p>
                        <h5 class="mb-0"><?php $QryV = mysqli_query($conn, "select id from users where status=0 and role='student'");
                                            echo '(' . mysqli_num_rows($QryV) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4">
            <a href="<?php echo $site_url;?>admin/course-list.php/">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-graduation-cap fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Courses</b></p>
                        <h5 class="mb-0"><?php $QryC = mysqli_query($conn, "select id from course where status=0");
                                            echo '(' . mysqli_num_rows($QryC) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4">
            <a href="javascript:void(0);">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-bell fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Notices</b></p>
                        <h5 class="mb-0"><?php $QryC = mysqli_query($conn, "select id from course where status=0");
                                            echo '(' . mysqli_num_rows($QryC) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4">
            <a href="javascript:void(0);">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-newspaper fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total News</b></p>
                        <h5 class="mb-0"><?php $QryC = mysqli_query($conn, "select id from students where status=0");
                                            echo '(' . mysqli_num_rows($QryC) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div> -->
        <div class="col-sm-6 col-xl-4">
            <a href="<?php echo $site_url;?>admin/blog-list.php/">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-blog fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Blogs</b></p>
                        <h5 class="mb-0"><?php $QryC = mysqli_query($conn, "select id from blog where status=0");
                                            echo '(' . mysqli_num_rows($QryC) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <!-- <div class="col-sm-6 col-xl-4">
            <a href="javascript:void(0);">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-bell fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Events</b></p>
                        <h5 class="mb-0"><?php $QryC = mysqli_query($conn, "select id from blog where status=0");
                                            echo '(' . mysqli_num_rows($QryC) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-4">
            <a href="javascript:void(0);">
                <div class="bg-light rounded d-flex h-100 align-items-center p-4" style="min-height:180px; filter:drop-shadow(0px 1px 2px gray);">
                    <i class="fa fa-question fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2" style="font-size:22px;"><b>Total Inquiry</b></p>
                        <h5 class="mb-0"><?php $QryC = mysqli_query($conn, "select id from contact_us where status=0");
                                            echo '(' . mysqli_num_rows($QryC) . ')'; ?></h5>
                    </div>
                </div>
            </a>
        </div> -->
    </div>
</div>
<!-- Content End -->

<!-- footer Start -->
<?php include_once('footer.php') ?>
<!-- footer End -->