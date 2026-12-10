  <!-- Sidebar Start -->
  <div class="sidebar pe-2 pb-3" style="border-right: 4px solid whitesmoke;">
      <nav class="navbar navbar-light" id="sidemenu" style="background-color: #c1c1c1;">
          <a href="index.php" class="navbar-brand mx-4 mb-3">
              <h3 class="text-primary"><img src="<?php echo $site_url;?>admin/img/auxai-logo.png" width="auto" height="60" class="img-fluid" alt="logo"></h3>
          </a>
          <div class="d-flex align-items-center ms-4 mb-2">
              <div class="position-relative">
                  <img class="rounded-circle" src="<?php echo $site_url;?>admin/img/avtar.png" alt=""
                      style="width: 40px; height: 40px;">
                  <div
                      class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                  </div>
              </div>
              <div class="ms-3">
                  <h6 class="mb-0"><?php echo ucfirst($role); ?></h6>
              </div>
          </div>
          <div class="d-flex align-items-center ms-4 mb-3 w-100"><a href="<?php echo $site_url; ?>"
                  target="_blank">Visit website</a></div>
          <div class="navbar-nav w-100" id="mainnav">
              <a href="<?php echo $site_url;?>admin/dashboard.php/" class="nav-item nav-link mb-1"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
              <a href="<?php echo $site_url;?>admin/blog-list.php/" class="nav-item nav-link mb-1"><i class="fa fa-blog me-2"></i>Blogs</a>
              <!-- <a href="<?php echo $site_url;?>admin/course-list.php/" class="nav-item nav-link mb-1"><i class="fas fa-graduation-cap me-2"></i>Courses</a>              -->
              <!-- <a href="<?php echo $site_url;?>admin/syllabus-list.php/"
                  class="nav-item nav-link mb-1">
                  <i class="fas fa-file-alt me-2"></i>Syllabus</a>
                  <a href="<?php echo $site_url;?>admin/material-list.php/"
                  class="nav-item nav-link mb-1">
                  <i class="fas fa-book me-2"></i>Study Material</a> -->
                <!-- <a href="<?php echo $site_url;?>admin/certificate-list.php/"
                  class="nav-item nav-link mb-1">
                  <i class="fas fa-book me-2"></i>Certificates</a> -->
              <!-- <div class="nav-item dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i
                          class="fas fa-user me-2"></i>Users</a>
                  <div class="dropdown-menu bg-transparent border-0">
                      <a href="admin/user"
                          class="dropdown-item "><i
                              class="fa fa-diamond  mx-2 px-2"></i>Add user</a>
                      <a href="admin/user-list"
                          class="dropdown-item"><i
                              class="fa fa-diamond  mx-2 px-2"></i>List</a>
                  </div>
              </div> -->
              <!-- <a href="<?php echo $site_url;?>admin/faculty-list.php/" class="nav-item nav-link mb-1"><i class="fas fa-users me-2"></i>Faculty</a>
              <a href="<?php echo $site_url;?>admin/students-list.php/" class="nav-item nav-link mb-1"><i class="fas fa-users me-2"></i>Learners</a>
              <a href="#" class="nav-item nav-link mb-1"><i class="fa fa-clock me-2"></i>Attendance</a>
              <a href="#" class="nav-item nav-link mb-1"><i class="fa fa-calendar me-2"></i>Academic Calender</a>
              <a href="#" class="nav-item nav-link mb-1"><i class="fa fa-bell me-2"></i>Events</a>
              <a href="<?php echo $site_url;?>admin/gallery-list.php/" class="nav-item nav-link mb-1"><i class="fa fa-image me-2"></i>Gallery</a>
              <a href="#" class="nav-item nav-link mb-1"><i class="fa fa-book me-2"></i>Study Material</a>
              <a href="<?php echo $site_url;?>admin/blog-list.php/" class="nav-item nav-link mb-1"><i class="fa fa-blog me-2"></i>Blogs</a>
              <a href="<?php echo $site_url;?>admin/news-list.php/" class="nav-item nav-link mb-1"><i class="fa fa-blog me-2"></i>News</a>
              <a href="#" class="nav-item nav-link mb-1"><i class="fa fa-bell me-2"></i>Notices</a>
              <a href="#" class="nav-item nav-link mb-1"><i class="fa fa-file me-2"></i>Report</a> -->
              <a href="<?php echo $site_url;?>admin/change-password.php/" class="nav-item nav-link mb-1"><i class="fas fa-key me-2"></i>Change password</a>
              <a href="<?php echo $site_url;?>admin/logout.php" class="nav-item nav-link"><i class="fa fa-power-off me-2"></i>Logout</a>
            </div>
      </nav>
  </div>
