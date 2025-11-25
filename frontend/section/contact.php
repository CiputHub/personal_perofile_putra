     <?php
include '../config/connection.php';

$qAbouts = "SELECT * FROM abouts";
$result_about = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));

$qContact = "SELECT * FROM contact";
$result_contact = mysqli_query($connect, $qContact) or die(mysqli_error($connect));
$itemAbout =$result_about->fetch_object(); 

?> 

 <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>contact jika ingin menghubungi saya silahkan kontak saya</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5 ">

            <div class="info-wrap" style="background-color:aliceblue;">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0 text-dark"></i>
                <div>
                  <h3>Alamat</h3>
                  <p></i><?= $itemAbout->addres ?></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0 text-dark"></i>
                <div>
                  <h3>Telepon</h3>
                  <p><?= $itemAbout->phone ?></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0 text-dark"></i>
                <div>
                  <h3>Email</h3>
                  <p><?= $itemAbout->email ?></p>
                </div>
              </div><!-- End Info Item -->

              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d719.9621667336272!2d108.65890244909359!3d-7.378691603364927!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1754881013291!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
               
            </div>
          </div>

          <div class="col-lg-7">
            <form action="action/contact/create_contact.php" method="post">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nama</label>
                  <input type="text" name="name" id="name-field" class="form-control" required="">
                </div>

                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Email</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Subjek</label>
                  <input type="text" class="form-control" name="subject" id="subject-field" required="">
                </div>
                
                <div class="col-md-12">
                  <label for="phone-field" class="pb-2">Nomor telepon</label>
                  <input type="text" class="form-control" name="phone" id="phone-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Pesan</label>
                  <textarea class="form-control" name="massage" rows="10" id="message-field" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
        
                  <button type="submit" name="tombol" class="btn btn-primary rounded-pill px-4 py-2 text-light">Kirim Pesan</button>
               
              </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section>