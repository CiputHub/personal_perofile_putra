<?php
    $qProject = "SELECT * FROM project";
    $result = mysqli_query($connect, $qProject) or die(mysqli_error($connect));
?>


<section id="portfolio" class="portfolio section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Projek</h2>
        <p>berisi tentang projek-projek apa saja yang pernah saya lakukan/buat, bisa berisi prestasi/programing/multimedia</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
             <?php
                $qCategory = mysqli_query($connect, "SELECT DISTINCT category FROM project");
                while($row = mysqli_fetch_object($qCategory)):
                $categorySlug = strtolower($row->category); // untuk class filter
             ?>
             <li data-filter=".filter-<?= $categorySlug ?>">
                <?= ucfirst($row->category) ?>
              </li>
              <?php endwhile; ?>
          </ul><!-- End Portfolio Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
             <?php while ($project = $result->fetch_object()): ?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app filter-<?= strtolower($project->category) ?>">
             <div class="card shadow-sm border-0 h-100">
    <img src="../storages/project/<?= $project->image ?>" 
         alt="<?= htmlspecialchars($project->title) ?>" 
         loading="lazy"
         style="width:100%; height:250px; object-fit:cover; display:block; border-radius:8px 8px 0 0;">
    <div class="card-body">
        <p class="card-text"><?= $project->title?></p>
          <!-- Tombol Preview -->
    <a href="../storages/project/<?= $project->image ?>" 
       class="glightbox preview-link btn btn-sm btn-primary"
       data-gallery="portfolio-gallery-app" 
       data-title="<?= htmlspecialchars($project->title) ?>" 
       data-description="<?= htmlspecialchars($project->description) ?>">
        <i class="bi bi-zoom-in"></i> Lihat
    </a>

    </div>
</div>
            </div><!-- End Portfolio Item -->
 <?php endwhile; ?>
          
        </div>

      </div>

    </section>