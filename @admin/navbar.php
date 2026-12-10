<!-- Navbar Start -->
<nav class="navbar navbar-expand navbar-light sticky-top px-4 py-0" style="background-color: #c1c1c1;">
    <a href="javascript:void(0);" class="sidebar-toggler flex-shrink-0">
        <i class="fa fa-bars"></i>
    </a>
    <div class="navbar-nav align-items-center ms-auto">
        <div class="nav-item dropdown">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img class="rounded-circle me-lg-2" src="<?php echo $site_url; ?>admin/img/avtar.png" alt=""
                    style="width: 40px; height: 40px;">
                <span class="d-none d-lg-inline-flex"><b>Welcome! </b> &nbsp;<?php echo $DataAdmin['name']; ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-end bg-white border-2 rounded-0 rounded-bottom m-0">
                <a href="<?php echo $site_url; ?>admin/logout.php" class="dropdown-item"><i class="fa fa-power-off"></i> Log Out</a>
            </div>
        </div>
    </div>
</nav>
<!-- Navbar End -->