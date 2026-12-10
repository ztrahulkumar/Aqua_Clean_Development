<?php include_once('header.php'); ?>

    <section class="ab-banner-container">
      <div class="p-banner">
        <div class="all-banner-overlay">
          <img src="./IMAGE/gallery-banner.webp" class="banner-img" />
        </div>
        <div class="p-banner-content container">
          <!-- Main heading -->
          <h1 class="p-banner-heading">Gallery</h1>
        </div>
      </div>
    </section>
    <div class="container py-5">
      <!-- <h2 class="text-center fw-bold mb-4">Gallery</h2> -->

      <!-- Tabs -->
      <ul class="nav nav-tabs justify-content-left mb-4 pb-4">
        <li class="nav-item gallery-tab">
          <button
            class="nav-link active"
            data-bs-toggle="tab"
            data-bs-target="#parts"
          >
            Parts (Cleaned Images)
          </button>
        </li>
        <li class="nav-item gallery-tab">
          <button
            class="nav-link"
            data-bs-toggle="tab"
            data-bs-target="#machines"
          >
            Machines
          </button>
        </li>
      </ul>

      <!-- Tab Content -->
      <div class="tab-content">
        <!-- Parts -->
        <div class="tab-pane fade show active" id="parts">
          <div class="row g-4 gallery-box-bg" id="partsGallery"></div>
        </div>

        <!-- Machines -->
        <div class="tab-pane fade" id="machines">
          <div class="row g-4 gallery-box-bg" id="machinesGallery"></div>
        </div>
      </div>
    </div>
    
    <?php include_once('footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Dynamic Images Script -->
    <script>
      // 👉 Yaha tum unlimited images add kar sakte ho
      const partsImages = [
        "./IMAGE/gallery/parts-1.png",
        "./IMAGE/gallery/parts-2.png",
        "./IMAGE/gallery/parts-3.png",
        "./IMAGE/gallery/parts-4.png",
        "./IMAGE/gallery/parts-5.png",
        "./IMAGE/gallery/parts-6.png",
        "./IMAGE/gallery/parts-7.png",
        "./IMAGE/gallery/parts-8.png",
        "./IMAGE/gallery/parts-9.png",
        "./IMAGE/gallery/parts-10.png",
        "./IMAGE/gallery/parts-11.png",
        "./IMAGE/gallery/parts-12.png",
        "./IMAGE/gallery/parts-13.png",
        "./IMAGE/gallery/parts-14.png",
        "./IMAGE/gallery/parts-15.png",
        "./IMAGE/gallery/parts-16.png",
      ];

      const machinesImages = [
        "./IMAGE/gallery/machines-1.png",
        "./IMAGE/gallery/machines-2.png",
        "./IMAGE/gallery/machines-3.png",
      ];

      // Load function
      function loadImages(images, containerId) {
        const container = document.getElementById(containerId);
        container.innerHTML = "";

        images.forEach((src) => {
          const col = document.createElement("div");
          col.className = "col-lg-3 col-md-4 col-sm-6";

          col.innerHTML = `
      <img src="${src}" class="img-fluid rounded shadow-sm">
    `;

          container.appendChild(col);
        });
      }

      // Initial load
      loadImages(partsImages, "partsGallery");
      loadImages(machinesImages, "machinesGallery");
    </script>