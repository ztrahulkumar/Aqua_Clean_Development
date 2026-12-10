<?php include_once('header.php'); ?>

    <section class="banner-container">
      <div class="p-banner ">
        <div class="all-banner-overlay">
          <img src="./IMAGE/blog/blog-banner.webp" class="banner-img" />
        </div>
        <div class="p-banner-content container">
          <!-- Main heading -->
          <h1 class="p-banner-heading">Blog</h1>
        </div>
      </div>
    </section>
    <!-- =====================blog section================== -->
    <section class="py-5">
      <div class="container">
        <div class="row g-6">
          <div
            class="col-lg-6 col-md-6 col-sm-12 text-left mb-5 p-heading-line-box p-heading-section "
          >
            <h4 class="fw-bold">Industry Insights & Blogs</h4>
            <p class="p-0">
              Stay updated with latest trends in industrial cleaning technology.
            </p>
          </div>
          <div
            class="col-lg-6 col-md-6 col-sm-12 d-flex justify-content-end mb-4"
          >
            <select id="sortFilter" class="form-select w-auto sort-btn">
              <option value="latest" class="option-text">Latest First</option>
              <option value="oldest">Oldest First</option>
              <option value="year-2026">Year 2026</option>
              <option value="year-2025">Year 2025</option>
            </select>
          </div>
        </div>
        <div class="row g-4" id="blog-render-container"></div>

        <div class="text-center mt-5" id="btn-wrapper" style="display: none">
          <button id="load-toggle-btn" class="cta-button border-0">
            View More Blogs
          </button>
        </div>
      </div>
    </section>

<?php include_once('footer.php'); ?>

<script>
      const blogData = [
        {
          id: 1,
          title:
            "Importance of Industrial Component Cleaning in Modern Manufacturing",
          date: "April 6, 2026",
          dateObj: new Date("2026-04-06"),
          img: "./IMAGE/blog/blog-1.webp",
          desc: "In today’s competitive manufacturing environment, precision and quality are non-negotiable.",
          link: "./blog_individuals_1.html",
        },
        {
          id: 2,
          title: "How Customized Cleaning Machines Improve Efficiency",
          date: "April 5, 2026",
          dateObj: new Date("2026-04-05"), // ✅ FIXED
          img: "./IMAGE/blog/blog-2.webp",
          desc: "Standard cleaning solutions may not always meet the unique requirements of every component.",
          link: "./blog_individuals_2.html",
        },
        {
          id: 3,
          title:
            "Automation in Industrial Cleaning – The Future of Manufacturing",
          date: "March 20, 2026",
          dateObj: new Date("2026-03-20"), //
          img: "./IMAGE/blog/blog-3.webp",
          desc: "Automation is transforming every aspect of manufacturing.",
          link: "./blog_individuals_3.html",
        },
        {
          id: 4,
          title: "Industrial Parts Cleaning Machine India – Complete Guide",
          date: "April 6, 2026",
          dateObj: new Date("2025-04-06"), // ✅ FIXED
          img: "./IMAGE/blog/blog-4.webp",
          desc: "Complete guide for manufacturers.",
          link: "./blog_individuals_4.html",
        },
        {
          id: 5,
          title: "Top Industrial Parts Cleaning Machine Manufacturers in India",
          date: "April 5, 2026",
          dateObj: new Date("2026-04-05"), // ✅ FIXED
          img: "./IMAGE/blog/blog-5.webp",
          desc: "Choosing the right partner is critical.",
          link: "./blog_individuals_5.html",
        },
        {
          id: 6,
          title:
            "Benefits of Using Industrial Component Cleaning Machines in India",
          date: "March 20, 2026",
          dateObj: new Date("2026-03-20"), // ✅ FIXED
          img: "./IMAGE/blog/blog-6.webp",
          desc: "Improving efficiency and global standards.",
          link: "./blog_individuals_6.html",
        },
      ];

      let isExpanded = false;
      const limit = 6;
      const container = document.getElementById("blog-render-container");
      const toggleBtn = document.getElementById("load-toggle-btn");
      const btnWrapper = document.getElementById("btn-wrapper");

      let currentFilter = "latest";

      function getFilteredData() {
        let filtered = [...blogData];

        if (currentFilter === "latest") {
          filtered.sort((a, b) => b.dateObj - a.dateObj);
        } else if (currentFilter === "oldest") {
          filtered.sort((a, b) => a.dateObj - b.dateObj);
        } else if (currentFilter.startsWith("year-")) {
          const year = currentFilter.split("-")[1];
          filtered = filtered.filter(
            (blog) => blog.dateObj.getFullYear() == year,
          );
        }

        return filtered;
      }

      function renderBlogs(showAll = false) {
        const filteredData = getFilteredData();

        const dataToRender = showAll
          ? filteredData
          : filteredData.slice(0, limit);

        const htmlContent = dataToRender
          .map(
            (blog) => `
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 border-0 shadow-sm hover-shadow transition ">

            <div class="position-relative overflow-hidden rounded-top">
              <img src="${blog.img}" class="card-img-top" alt="${blog.title}">

              <span class="position-absolute top-0 start-0 m-3 badge blog-badge bg-white rounded-pill px-3 text-dark shadow-sm">
                ${blog.dateObj.toLocaleDateString("en-US", {
                  year: "numeric",
                  month: "long",
                  day: "numeric",
                })}
              </span>
            </div>

            <div class="card-body p-0 py-4">
              <h5>${blog.title}</h5>
              <p class="text-muted small">${blog.desc}</p>

              <a href="${blog.link}" class="nav-link w-50 text-center p-2 m-0">Read More</a>
            </div>

          </div>
        </div>
      `,
          )
          .join("");
        container.innerHTML = htmlContent;
      }
      // ========================================
      document.getElementById("sortFilter").addEventListener("change", (e) => {
        currentFilter = e.target.value;
        isExpanded = false;
        toggleBtn.textContent = "View More Blogs";
        renderBlogs(false);
      });

      if (blogData.length > limit) {
        btnWrapper.style.display = "block";
      }

      toggleBtn.addEventListener("click", () => {
        isExpanded = !isExpanded;
        renderBlogs(isExpanded);
        toggleBtn.textContent = isExpanded ? "View Less" : "View More Blogs";
      });

      renderBlogs();
    </script>