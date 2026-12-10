<?php include_once('header.php'); ?>
    <section class="">
      <div class="p-banner">
        <div class="all-banner-overlay">
          <img src="./IMAGE/case-studies-1-banner.webp" class="banner-img" />
        </div>
        <div class="p-banner-content container">
          <!-- Main heading -->
          <h1 class="p-banner-heading">
            Automotive Component Cleaning
            <span> Rotary Basket Washing Machine</span>
          </h1>
        </div>
      </div>
    </section>
    <!-- =======================start-case-studies-1-body====================== -->
    <section class="estate-card-box">
      <div class="estate-card container">
        <div class="" data-target="benefits">              
              <div class="industry-text box-text">
                <h3><span>Industry / </span>Automotive Manufacturing</h3>
              </div>
            </div>
        <div class="blog-split-panel">
          <!-- LEFT: 5 boxes with SVG icons (unchanged) -->
          <div class="boxes-left">         
            <!-- box 1 - Challenges (chart line) -->
            <div class="info-box active" data-target="challenges">
              <div class="box-icon">
               <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M12 2L2 19h20L12 2zm0 4l7.5 13h-15L12 6zm-1 5v4h2v-4h-2zm0 6v2h2v-2h-2z"
                  />
                </svg>
              </div>
              <div class="box-text">
                <h3>Challenge</h3>
              </div>
            </div>

            <!-- box 2 - Solutions (warning triangle) -->
            <div class="info-box" data-target="scope">
              <div class="box-icon">
                 <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 8h-2v2h-2V8h-2V6h2V4h2v2h2v2zm-6 10v-3.5c0-.8-.7-1.5-1.5-1.5h-3c-.8 0-1.5.7-1.5 1.5V18H4v-7.5c0-1.1.4-2.1 1-2.8l4.2-3.7c.5-.5 1.1-.8 1.8-.8s1.3.3 1.8.8L17 7.7c.3.3.5.7.5 1.1H20c0-1.1-.4-2.1-1.1-2.9l-4.2-3.7C14 1.4 13 1 12 1s-2 .4-2.9 1.2L5 5.9c-.6.6-1 1.5-1 2.4V19c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-1h-6z"></path>
                        </svg>
              </div>
              <div class="box-text">
                <h3>Solution</h3>
              </div>
            </div>     
             <!-- box 3 - Result (warning triangle) -->
            <div class="info-box" data-target="value">
              <div class="box-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3 3h18v18H3V3zm2 2v14h14V5H5zm2 10l3-3 2 2 4-4 1 1-5 5-2-2-2 2-1-1z"/>
                </svg>
              </div>
              <div class="box-text">
                <h3>Results</h3>
              </div>
            </div>       
          </div>

          <!-- RIGHT: content panel (background square added via pseudo‑element) -->
          <div class="content-right">
            <div class="dynamic-content" id="rightContent"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- =======================end-case-studies-1-body====================== -->
      <!-- ================= STATS ================= -->
    <section class="stats-section">
      <!-- Background with Gradient -->
      <div class="stats-background"></div>
      <!-- Statistics Container -->
      <div class="stats-container">
        <div class="stats-grid">
          <!-- Stat Card 1 -->
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-industry"></i>
            </div>
            <div class="stat-number">20+</div>
            <div class="stat-label">Years in industry</div>
          </div>

          <!-- Stat Card 2 -->
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-users"></i>
            </div>
            <div class="stat-number">250+</div>
            <div class="stat-label">No. of customers</div>
          </div>

          <!-- Stat Card 3 -->
          <div class="stat-card">
            <div class="stat-icon">
              <i class="fas fa-cogs"></i>
            </div>
            <div class="stat-number">500+</div>
            <div class="stat-label">Machine manufactured</div>
          </div>
        </div>
      </div>
    </section>
    <!-- ================END-STATS================ -->
    <!-- ==============Lead Generation Section============= -->
    <section class="cta-section case-studies-cta-section">
      <div class="cta-container">
        <div class="cta-grid">
          <!-- Text Box -->
          <div class="cta-text">
            <span class="cta-subtitle">Looking for an</span>
            <h2>Industry-Specific Cleaning Solution?</h2>
          </div>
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
    <!-- ==============END Lead Generation Section============= -->
    <?php include_once('footer.php'); ?>
<script>
        (function() {
            // exact same content mapping
            const contentMap = {                
                challenges: {
                    heading: "Client Challenge",
                    body: `<p>A leading automotive component manufacturer was facing persistent challenges in cleaning precision components after CNC machining. The parts were contaminated with machining oil, coolant residue, metal chips, and dust particles generated during the machining process.</p>
                    <p>The existing cleaning process relied largely on manual methods, which were time-consuming, inconsistent, and dependent on operator handling. In several cases, residual contaminants remained on the components, affecting their readiness for assembly and increasing the chances of quality rejection.
</p>
                    <p>Additionally, the manual process slowed down production flow and required significant labor, making it difficult for the client to maintain both cleanliness standards and production efficiency.
</p>`
                },
                scope: {
                    heading: "Solution by Aqua Clean Systems",
                    body: `<p>
                      Aqua Clean Systems designed and installed a Rotary Basket Spray Washing Machine specifically tailored to the client’s component cleaning requirements. 
                      The system featured multi-stage cleaning with high-pressure spray nozzles, heated cleaning solution, and an integrated hot-air drying system.</p>
                      <p>The rotary basket mechanism ensured that components rotated during the washing cycle, allowing cleaning solution to reach all surfaces uniformly. Multiple components could be loaded in the basket simultaneously, enabling efficient batch processing and improved cleaning consistency.
</p>`
                },
                value: {
                    heading: "Results",
                    body: `<ul>
                        <li>40% reduction in overall cleaning time</li>
                        <li>Significantly improved cleanliness of components before assembly</li>
                        <li>Uniform cleaning quality across large batches of parts</li>
                        <li>Reduced dependence on manual cleaning and lower operational costs</li>
                        <li>Improved production efficiency and workflow consistency</li>
                    </ul>`
                }
            };

            const boxes = document.querySelectorAll('.info-box');
            const rightDiv = document.getElementById('rightContent');

            function setActiveBox(targetId) {
                boxes.forEach(b => b.classList.remove('active'));
                const activeBox = document.querySelector(`.info-box[data-target="${targetId}"]`);
                if (activeBox) activeBox.classList.add('active');

                if (contentMap[targetId]) {
                    rightDiv.innerHTML = `
                        <div class="content-main-heading">${contentMap[targetId].heading}</div>
                        <div class="content-description">${contentMap[targetId].body}</div>
                    `;
                }
            }

            boxes.forEach(box => {
                box.addEventListener('click', function(e) {
                    const target = this.getAttribute('data-target');
                    if (target) setActiveBox(target);
                });
            });

            // initial active box (first)
            setActiveBox('challenges');
        })();
    </script>
