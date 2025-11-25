    <?php
include '../config/connection.php';

$qAbouts = "SELECT * FROM abouts";
$result_about = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));
$qResume = "SELECT * FROM resumes";
$result_resume = mysqli_query($connect, $qResume) or die(mysqli_error($connect));
$itemAbout =$result_about->fetch_object(); 

?> 
<section id="resume" class="resume section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Resume</h2>
        <p>tentang data riwayat saya dan ringkasannya</p>
      </div><!-- End Section Title -->

        <div class="container">

        <div class="row">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <h3 class="resume-title">Sumary</h3>
            <div class="resume">
              
              <h5><p><?= $itemAbout->sumary ?></p></h5>
            
        <a href="#contact" class="btn btn-outline-primary">
            <i class="bi bi-chat-dots me-1"></i> Kirim Pesan
        </a>
        <a href="https://wa.me/081511535109"  target="_blank" class="btn btn-outline-primary">
            <i class="bi bi-whatsapp"></i> Hubungi saya
        </a>
            </div><!-- Edn Resume Item -->

         

           
          </div>


          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <h3 class="resume-title">Data Riwayat</h3>
              <?php while ($itemResume = $result_resume->fetch_object()): ?>
            <div class="resume-item pb-0">
              <h4><?= $itemResume->job ?></h4>
              <p><em><?= $itemResume->description ?></em></p>
              <ul>
                <li><?= $itemResume->date ?></li>
                <li><?= $itemResume->place ?></li>
              </ul>
            </div><!-- Edn Resume Item -->
             <?php endwhile; ?>


          </div>

    

        </div>

      </div>

<!-- data riwayat -->
    

    </section>