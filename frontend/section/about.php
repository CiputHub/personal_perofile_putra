<?php
include '../config/connection.php';

$qAbouts = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));
$item =$result->fetch_object(); 

?>  
  
  <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <p>Berisi Informasi tentang saya Inka Afrian Saputra</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          <div class="col-lg-4 text-center">
            <img src="../storages/about/<?= $item->image?>" class="img-fluid" alt="">
           <div class="d-flex justify-content-center gap-2 flex-wrap"  style="padding-top: 33px;">
        <a href="https://drive.google.com/file/d/1FYexiT5M8ut4QJQWg3z-kns0oAi2PE6Z/view?usp=drive_link" 
           class="btn btn-primary">
            <i class="bi bi-download me-1"></i> Download CV
        </a>
        <a href="https://wa.me/081511535109"  target="_blank" class="btn btn-outline-primary">
            <i class="bi bi-whatsapp"></i> Hubungi saya
        </a>
    </div>
          </div>
          <div class="col-lg-8 content">
            <h2>Siswa/Pelajar</h2>
           
            <div class="row mt-5">
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Nama:</strong> <span> <?= $item->name?></span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Umur:</strong> <span>17</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Tanggal Lahir:</strong> <span><?= $item->born?></span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Telepon:</strong> <span><?= $item->phone?></span></li>
                 
                </ul>
              </div>
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span><?= $item->email?></span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Jurusan:</strong> <span>PPLG</span></li>
                   <li><i class="bi bi-chevron-right"></i> <strong>Alamat:</strong> <span><?= $item->addres?></span></li>
                </ul>
              </div>
            </div>
            <p class="py-3">
              <?= $item->description?>
            </p>
          </div>
        </div>

      </div>

    </section>