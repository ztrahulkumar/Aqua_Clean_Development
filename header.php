<?php include_once('includes/config.php'); ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Aqua Clean System</title>
  <!--favicon icon-->
  <link rel="icon" href="IMAGE/f-logo.png" type="image/png" sizes="16x16" />
  <!-- Google Fonts (Montserrat + Mukta) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Mukta:wght@200..800&display=swap"
    rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- Main CSS -->
  <link rel="stylesheet" href="CSS/style.css" />
  <link rel="stylesheet" href="CSS/responsive.css" />

  <!-- Main JS -->
  <script src="JS/script.js" defer></script>
</head>

<body class="no-copy">
  <!-- ================= HEADER TOP ================= -->
  <!-- <section class="header-top">
      <div class="container">
        <div class="top-bar">
          <div class="social-icons">
            <a href="#" class="facebook" title="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="instagram" title="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="linkedin" title="LinkedIn">
              <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" class="twitter" title="Twitter/X">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="youtube" title="YouTube">
              <i class="fab fa-youtube"></i>
            </a>
          </div>
          <div class="top-contact-info">
            <div class="contact-item">
              <i class="fas fa-phone-alt"></i>
              <span>+91 94220 05642</span>
            </div>
            <div class="contact-item">
              <i class="fas fa-envelope"></i>
              <span>Info@Aquaclean.Co.In</span>
            </div>
          </div>
        </div>
      </div>
    </section> -->
  <!-- =================END HEADER TOP ================= -->

  <!-- ================= HEADER / NAV ================= -->
  <section class="logosection sticky-top">
    <div class="container">
      <header class="header">
        <div class="logo-container">
          <div class="logo">
            <a href="<?php echo $site_url; ?>"><img src="./IMAGE/Aqua logo.png" alt="Aquaclean Logo" /></a>
          </div>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">
          <i class="fas fa-bars"></i>
        </button>
        <ul class="nav-menu" id="navMenu">
          <li><a href="<?php echo $site_url; ?>">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li class="has-dropdown">
            <a href="products.php">
              Products
              <span class="dropdown-indicator"><i class="fas fa-chevron-down"></i></span>
            </a>
            <ul class="dropdown-menu products-dropdown">
              <div class="mega-menu-column">
                <!-- <h4>Industrial Solutions</h4> -->
                <li>
                  <a href="ultrasonic_parts_cleaning_machines.php">Ultrasonic cleaning system</a>
                </li>
                <li><a href="aqua_prime.php">Aqua Prime</a></li>
                <li>
                  <a href="roto_flood_immersion.php">Roto-Flood</a>
                </li>
                <li>
                  <a href="roto_cabinet_washers.php">Roto-Cab</a>
                </li>
                <li>
                  <a href="roto_clean_spray_washers.php">Roto-Clean</a>
                </li>
                <li>
                  <a href="conveyor_washers.php">Conveyor</a>
                </li>
                <li>
                  <a href="carousel_spray_washers.php">Carousel</a>
                </li>
                <li>
                  <a href="spray_pretreatment_washers.php">Pre treatment</a>
                </li>

                <li><a href="bin_washers.php">Bin/Tray Washers</a></li>
                <li>
                  <a href="special_purpose_cleaning_machines.php">Special Purpose Cleaning Machines</a>
                </li>
              </div>
            </ul>
          </li>
          <li><a href="capabilities.php">Capabilities</a></li>
          <li><a href="sectors.php">Sectors</a></li>
          <li><a href="gallery.php"> Gallery</a></li>
          <li><a href="our_clients.php">Our Clients</a></li>
          <li><a href="case_studies.php">Case Studies</a></li>
          <li><a href="blog.php">Blog</a></li>
          <li>
            <a href="contact_us.php" class="contact-btn">Contact Us</a>
          </li>
        </ul>
      </header>
    </div>
  </section>
  <!-- =================END HEADER / NAV ================= -->