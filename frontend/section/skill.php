<?php
include '../config/connection.php';
$qskill = "SELECT * FROM skills";
$result = mysqli_query($connect, $qskill) or die(mysqli_error($connect));
?> 

<section id="skills" class="skills section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Skills</h2>
    <p>Berisi tentang skill apa saja dan berapa persen pemahaman saya dalam mempelajari skill IT selama ini.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row skills-content skills-animation row">
    
     <?php while ($item = $result->fetch_object()): ?>
        <div class="progress mb-3">
          <span class="skill">
            <?= htmlspecialchars($item->skill) ?>
            <i class="val"><?= htmlspecialchars($item->percent) ?>%</i>
          </span>

          <!-- Pindahkan popover ke progress-bar-wrap -->
          <div class="progress-bar-wrap"
               tabindex="0"
               data-bs-toggle="popover"
               data-bs-trigger="hover focus"
               title="<span class='text-capitalize'><?= htmlspecialchars($item->skill) ?></span>" 
               data-bs-content="<span class='text-capitalize'><?= htmlspecialchars($item->description) ?></span>" 
               data-bs-html="true">
               
            <div class="progress-bar" 
                 role="progressbar" 
                 aria-valuenow="<?= $item->percent ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100" 
                 style="width: <?= $item->percent ?>%;">
            </div>
          </div>
        </div><!-- End Skills Item -->
      <?php endwhile; ?>  

    </div>
  </div>

</section>

<!-- Bootstrap JS & Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Inisialisasi Popover -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
  popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl, {
      trigger: 'hover focus',
      container: 'body'
    })
  })
})
</script>
