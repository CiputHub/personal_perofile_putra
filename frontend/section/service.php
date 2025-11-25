    <?php
include '../config/connection.php';

$services = "SELECT * FROM services";
$result = mysqli_query($connect, $services) or die(mysqli_error($connect));


?> 
 <section id="stats" class="stats section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Service</h2>
        <p>service isinya jasa-jasa apa saja yang saya punya/sediakan</p>
      </div><!-- End Section Title -->
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        
        <div class="row gy-4">
            <?php while ($item = $result->fetch_object()):?>
          <div class="col-lg-3 col-md-6">
            <div class="stats-item" style="background: <?= $item->color ?>;">
               <div class="icon-wrapper">
                              <i class="<?= $item->icon ?>"></i>
                          </div>
      
              <p><strong><?= $item->job ?></strong></p>
            </div>
          </div><!-- End Stats Item -->
   <?php endwhile;?>

        </div>

      </div>

    </section>