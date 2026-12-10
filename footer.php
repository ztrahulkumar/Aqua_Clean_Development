
    <!-- ================= FOOTER ================= -->
    <section>
      <!-- <div class="footer" style="position: relative; width: 100%; background: url('./IMAGE/footer\ bg.png');"> -->
      <div class="footer">
        <!-- Chat Icon -->
        <div class="chat-icon">
          <a href="#" class="chat-float chat-gradient">
            <i class="fas fa-comment-dots"></i>
          </a>
        </div>

        <div class="footer-overlay container">
          <div class="logo-cont">
            <img src="./IMAGE/footer logo.png" alt="logo" />
            <div class="footer-container">
              <!-- LEFT -->
              <div class="footer-about">
                <p class="details">
                  20+ years of engineering excellence delivering
                  high-performance industrial cleaning systems. A
                  state-of-the-art Pune facility building export-ready solutions
                  that meet global standards. Empowering industries with
                  cleaner, safer, and more efficient operations—backed by strong
                  support.
                </p>

                <!-- Social Icons (just below subheading) -->
              </div>

              <!-- MIDDLE -->
              <div class="footer-links">
                <h3>Navigation</h3>
                <ul>
                  <li><a href="index.php">Home</a></li>
                  <li><a href="about.php">About</a></li>
                  <li><a href="Products.php">Products</a></li>
                  <li><a href="sectors.php">Sectors</a></li>
                  <li><a href="capabilities.php">Capabilities</a></li>
                  <li><a href="our_clients.php">Our Clients</a></li>
                  <li><a href="case_studies.php">Case Studies</a></li>
                  <li><a href="gallery.php">Gallery</a></li>
                  <li><a href="blog.php">Blog</a></li>
                  <li><a href="contact_us.php">Contact Us</a></li>
                </ul>
              </div>
              <!-- MIDDLE -->
              <div class="footer-links">
                <h3>Follow Us</h3>
                <ul>
                  <li>
                    <a
                      href="https://www.linkedin.com/company/aqua-clean-systems-pvt-ltd/"
                      >LinkedIn</a
                    >
                  </li>
                  <li>
                    <a href="https://www.instagram.com/aquacleansystemspvtltd/"
                      >Instagram</a
                    >
                  </li>
                  <li>
                    <a href="https://www.facebook.com/aquacleansystems20"
                      >Facebook</a
                    >
                  </li>
                </ul>
              </div>

              <!-- RIGHT -->
              <div class="official-info">
                <h3>Official info</h3>
                <div class="right-info">
                  <div class="info-item">
                    <i class="fas fa-map-marker-alt info"></i>
                    <span>
                      Plot No. PAP-V-62, MIDC Chakan (Phase II), Vasuli, Khed,
                      Pune 410501
                    </span>
                  </div>

                  <div class="info-item">
                    <i class="fas fa-envelope info"></i>
                    <span>info@aquaclean.co.in</span>
                  </div>

                  <div class="info-item">
                    <i class="fas fa-phone-alt info"></i>
                    <span>+91 94220 05642</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="social-icons">
              <a
                href="https://www.facebook.com/aquacleansystems20"
                class="facebook"
                ><i class="fab fa-facebook-f"></i
              ></a>
              <a
                href="https://www.instagram.com/aquacleansystemspvtltd/"
                class="instagram"
                ><i class="fab fa-instagram"></i
              ></a>
              <a
                href="https://www.linkedin.com/company/aqua-clean-systems-pvt-ltd/"
                class="linkedin"
                ><i class="fab fa-linkedin-in"></i
              ></a>
              <!-- <a href="#" class="twitter"><i class="fab fa-twitter"></i></a> -->
              <a href="#" class="youtube"><i class="fab fa-youtube"></i></a>
            </div>
          </div>

          <div class="footer-bottom">
            <div class="copy-right">
              Copyright © <?php echo date('Y'); ?> by Aqua Clean Systems Pvt.Ltd.
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- =================END FOOTER ================= -->
  </body>
</html>

<script>
//   document.querySelectorAll('.nav-link').forEach(link => {
//     if (link.href === window.location.href) {
//         link.classList.add('active');
//     }
// });

// document.querySelectorAll('.nav-menu ul').forEach(link => {
//   if (link.href === window.location.href) {
//     link.closest('li').querySelector('a').classList.add('active');
//   }
// });

// document.querySelectorAll('.dropdown-item').forEach(link => {
//     if (link.href === window.location.href) {
//         link.classList.add('active');
//     }
// });
</script>
<script>
  const currentPage = window.location.pathname.split("/").pop();

  document.querySelectorAll("ul li a").forEach(link => {
    let linkPage = link.getAttribute("href");

    if (!linkPage || linkPage === "#") return;

    linkPage = linkPage.split("?")[0]; // remove query params

    if (currentPage === linkPage) {
      link.classList.add("active");

      let li = link.closest("li");
      if (li) li.classList.add("active");

      let dropdown = link.closest(".has-dropdown");
      if (dropdown) dropdown.classList.add("active");
    }
  });
</script>