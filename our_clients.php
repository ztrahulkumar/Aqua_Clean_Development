<?php include_once('header.php'); ?>

    <section class="ab-banner-container">
      <div class="p-banner">
        <div class="all-banner-overlay">
          <img src="./IMAGE/our-clients-banner.webp" class="banner-img" />
        </div>
        <div class="p-banner-content container">
          <!-- Main heading -->
          <h1 class="p-banner-heading">Our Clients</h1>
        </div>
      </div>
    </section>
    <section>
      <div class="floating-dots">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
      </div>

      <div class="container p-tb">
        <div class="heading-wrapper">
          <div class="trust-badge">
            <i class="fas fa-handshake fa-fw"></i>
            <span>Global Partner Network</span>
            <i class="fas fa-arrow-right fa-xs ms-1"></i>
          </div>
          <div class="heading-underline">
            <h1 class="client-heading">Our Esteemed Clients</h1>
          </div>
          <p class="description-text">
            <i
              class="fas fa-quote-left me-2 text-primary opacity-75"
              style="font-size: 0.9rem"
            ></i>
            At Aqua Clean Systems, our greatest strength lies in the trust our
            clients place in us. Over the years, we have built strong
            relationships with leading manufacturers by consistently delivering
            high-performance industrial cleaning solutions. Our clients come
            from a wide range of industries where precision, cleanliness, and
            reliability are critical. Each project we undertake is backed by a
            deep understanding of the client’s requirements and a commitment to
            delivering results that exceed expectations.
          </p>
          <p class="out-clients-p pb-4 mb-0">
            We are proud to work with a growing network of reputed organizations
            across India and beyond.
          </p>
        </div>

        <!-- LOGO GRID: Dynamically filled with 39 logos using LOCAL IMAGES from IMAGE folder -->
        <div id="clientGridContainer" class="clients-grid"></div>
      </div>
    </section>
    <!-- ============================================cta-enquiry form========================================= -->
    <section class="py-5 form-bg">
      <div class="container">
        <div class="row align-items-center g-5 cta-form-section">
          <div class="col-lg-7 text-center text-lg-start anim-left">
            <h2 class="display-5 fw-bold mb-3">Be Our Next Success Story</h2>
            <p class="lead text-muted mb-4">
              Join our growing list of satisfied clients and experience the
              difference with Aqua Clean Systems.
            </p>
            <section>
              <div class="cta-container">
                <div class="cta-grid">
                  <!-- Button Box -->
                  <div class="cta-buttons">
                    <!-- <a href="#" class="btn-outline">Contact our experts</a> -->
                    <a href="contact_us.html" class="cta-button-sty">
                      Contact our experts
                    </a>
                    <a
                      href="./PDF/Aqua_PDF.pdf"
                      target="_blank"
                      download
                      class="catalogue-cta-button"
                      ><i class="fas fa-download"></i> DOWNLOAD CATALOGUE</a
                    >
                  </div>
                </div>
              </div>
            </section>
          </div>

          <div class="col-lg-5">
            <div class="card border-0 shadow-lg p-4 rounded-4 enq-form-bg mt-5">
              <h4 class="mb-4 fw-bold text-center">Enquire Now</h4>
              <form action="#" method="post">
                <div class="mb-3">
                  <label
                    for="name"
                    class="form-label small fw-semibold form-txt"
                    >Full Name</label
                  >
                  <input
                    type="text"
                    class="form-control form-control-lg bg-light border-0 fs-6"
                    id="name"
                    placeholder="Enter your name"
                    required
                  />
                </div>

                <div class="mb-3">
                  <label
                    for="email"
                    class="form-label medium fw-semibold form-txt"
                    >Email Address</label
                  >
                  <input
                    type="email"
                    class="form-control form-control-lg bg-light border-0 fs-6"
                    id="email"
                    placeholder="name@company.com"
                    required
                  />
                </div>

                <div class="mb-3 select-bg">
                  <label
                    for="sector"
                    class="form-label small fw-semibold form-txt"
                    >Industry Sector</label
                  >
                  <select
                    class="form-select form-select-lg bg-light border-0 fs-6"
                    id="sector"
                  >
                    <option selected disabled>Select Sector</option>
                    <option value="automotive">Automotive Industry</option>
                    <option value="railway">Railway Industry</option>
                    <option value="aviation">Aviation Industry</option>
                    <option value="electronics">Electronics Industry</option>
                  </select>
                </div>

                <div class="mb-4 text-bg">
                  <label
                    for="message"
                    class="form-label small fw-semibold form-txt"
                    >Message</label
                  >
                  <textarea
                    class="form-control bg-light border-0 fs-6"
                    id="message"
                    rows="3"
                    placeholder="Tell us about your requirement"
                  ></textarea>
                </div>

                <div class="d-grid">
                  <button
                    type="submit"
                    class="btn btn-primary btn-lg fw-bold shadow-sm py-3 rounded-pill cta-bg text-uppercase"
                  >
                    Submit Enquiry
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <?php include_once('footer.php'); ?>

    <script>
      //=========================== client logo script==================

      // Array of 39 local image paths from IMAGE folder
      // Format: "./IMAGE/logo-1.png", "./IMAGE/logo-2.png", etc.
      // You can rename your actual logo files to match this pattern or update the array below
      const localLogos = [
        "./IMAGE/all-logos/c-logo-1.png",
        "./IMAGE/all-logos/c-logo-2.png",
        "./IMAGE/all-logos/c-logo-3.png",
        "./IMAGE/all-logos/c-logo-4.png",
        "./IMAGE/all-logos/c-logo-5.png",
        "./IMAGE/all-logos/c-logo-6.png",
        "./IMAGE/all-logos/c-logo-7.png",
        "./IMAGE/all-logos/c-logo-8.png",
        "./IMAGE/all-logos/c-logo-9.png",
        "./IMAGE/all-logos/c-logo-10.png",
        "./IMAGE/all-logos/c-logo-11.png",
        "./IMAGE/all-logos/c-logo-12.png",
        "./IMAGE/all-logos/c-logo-13.png",
        "./IMAGE/all-logos/c-logo-14.png",
        "./IMAGE/all-logos/c-logo-15.png",
        "./IMAGE/all-logos/c-logo-16.png",
        "./IMAGE/all-logos/c-logo-17.png",
        "./IMAGE/all-logos/c-logo-18.png",
        "./IMAGE/all-logos/c-logo-19.png",
        "./IMAGE/all-logos/c-logo-20.png",
        "./IMAGE/all-logos/c-logo-21.png",
        "./IMAGE/all-logos/c-logo-22.png",
        "./IMAGE/all-logos/c-logo-23.png",
        "./IMAGE/all-logos/c-logo-24.png",
        "./IMAGE/all-logos/c-logo-25.png",
        "./IMAGE/all-logos/c-logo-26.png",
        "./IMAGE/all-logos/c-logo-27.png",
        "./IMAGE/all-logos/c-logo-28.png",
        "./IMAGE/all-logos/c-logo-29.png",
        "./IMAGE/all-logos/c-logo-30.png",
        "./IMAGE/all-logos/c-logo-31.png",
        "./IMAGE/all-logos/c-logo-32.png",
        "./IMAGE/all-logos/c-logo-33.png",
        "./IMAGE/all-logos/c-logo-34.png",
        "./IMAGE/all-logos/c-logo-35.png",
        "./IMAGE/all-logos/c-logo-36.png",
        "./IMAGE/all-logos/c-logo-37.png",
        "./IMAGE/all-logos/c-logo-38.png",
        "./IMAGE/all-logos/c-logo-39.png",
      ];

      // Alternative company names for alt text and fallback
      const companyNames = [
        "Google",
        "Microsoft",
        "Amazon",
        "IBM",
        "Apple",
        "Meta",
        "Netflix",
        "Adobe",
        "Salesforce",
        "Oracle",
        "SAP",
        "Uber",
        "Airbnb",
        "Spotify",
        "Slack",
        "Zoom",
        "Shopify",
        "Stripe",
        "PayPal",
        "Cisco",
        "Intel",
        "NVIDIA",
        "AMD",
        "Tesla",
        "SpaceX",
        "LinkedIn",
        "Twitter",
        "WhatsApp",
        "Instagram",
        "Pinterest",
        "Snapchat",
        "TikTok",
        "Reddit",
        "Dropbox",
        "Atlassian",
        "HubSpot",
        "Canva",
        "Figma",
        "GitHub",
      ];

      // ONE LINE (formatted for readability) - generates 39 logos using local images
      document.getElementById("clientGridContainer").innerHTML = Array.from(
        { length: 39 },
        (_, i) => `
          <div class="client-card" style="--order:${i}">
            <div class="logo-wrapper">
              <img 
                class="client-logo-img" 
                src="${localLogos[i]}" 
                alt="${companyNames[i]} - Trusted Partner"
                onerror="this.onerror=null; this.src='https://placehold.co/400x200/3b82f6/ffffff?text=${companyNames[i].charAt(0)}+&fontsize=48'; this.title='Logo not found, showing placeholder'"
              >
            </div>
          </div>
        `,
      ).join("");

      //  =========================cta form script

      const items = document.querySelectorAll(".anim-left, .anim-right");

      window.addEventListener("scroll", () => {
        items.forEach((el) => {
          const top = el.getBoundingClientRect().top;
          const windowHeight = window.innerHeight;

          if (top < windowHeight - 100) {
            el.classList.add("show");
          }
        });
      });

      //  =========================cta form script

      const cards = document.querySelectorAll(".cta-form-section");

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("show");
            }
          });
        },
        { threshold: 0.3 },
      );

      cards.forEach((card) => {
        observer.observe(card);
      });
    </script>
  