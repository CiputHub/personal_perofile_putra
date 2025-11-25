<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo "<script>
    alert('anda belum login');
    window.location.href='../user/login.php';
    </script>";
    exit();
}

$activePage = 'dashboard';
?>
<!-- dasbor -->
 

<?php
include '../../../config/connection.php';

// Cek session admin
if (!isset($_SESSION['admin_logged_in'])) {
  echo "<script>
            alert('Anda harus login terlebih dahulu');
            window.location.href='../user/login.php';
        </script>";
  exit();
}

// Ambil data profil terakhir
$qProfil = "SELECT * FROM abouts ORDER BY id DESC LIMIT 1";
$resProfil = mysqli_query($connect, $qProfil);
$dataProfil = ($resProfil && $resProfil->num_rows > 0) ? mysqli_fetch_object($resProfil) : null;

// Data default
$nama = is_object($dataProfil) ? $dataProfil->name : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../../partials/header.php'; ?>

<body>
  <div class="container-scroller">
    <?php include '../../partials/navbar.php'; ?>

    <div class="container-fluid page-body-wrapper">
      <?php include '../../partials/sidebar.php'; ?>
<div class="text-uppercase" id="layoutSidenav_content">
      <div class="main-panel">
        <div class="content-wrapper" style="padding-left: 20px; padding-right: 20px;">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <!-- <div class="card-header d-flex align-items-center justify-content-between">
                  <h5>Dashboard</h5>
                  <span class="text-muted"><?= date('d F Y') ?></span>
                </div> -->
                <div class="card-body">
                  <div class="row">
                    <!-- Card Welcome -->
                    <div class="col-md-12 mb-4">
                      <div class="card bg-secondary text-dark">
                        <div class="card-body text-center py-5">
                          <h1 class="fw-bold">SELAMAT DATANG</h1>
                          <p class="mb-0 text-uppercase">Master <?= htmlspecialchars($nama) ?></p>
                        </div>
                      </div>
                    </div>

                    <!-- Statistik Cepat -->
                    <div class="col-md-4 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center">
                            <div>
                              <h6 class="text-muted">Total skill</h6>
                              <?php
                              $qCountskill = "SELECT COUNT(*) as total FROM skills";
                              $resCountskill = mysqli_query($connect, $qCountskill);
                              $totalskill = mysqli_fetch_object($resCountskill)->total;
                              ?>
                              <h3 class="mb-0"><?= $totalskill ?></h3>
                            </div>
                            <div class="p-3 mb-2 bg-primary bg-opacity-10 p-3 rounded">
                              <i class="fa-solid fa-screwdriver-wrench" style="font-size: 2rem;"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center">
                            <div>
                              <h6 class="text-muted">Total Blog</h6>
                              <?php
                              $qCountBlog = "SELECT COUNT(*) as total FROM blogs";
                              $resCountBlog = mysqli_query($connect, $qCountBlog);
                              $totalBlog = mysqli_fetch_object($resCountBlog)->total;
                              ?>
                              <h3 class="mb-0"><?= $totalBlog ?></h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                              <i class="fa-solid fa-newspaper" style="font-size: 2rem;"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-4 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center">
                            <div>
                              <h6 class="text-muted">Total Project</h6>
                              <?php
                              $qCountProject = "SELECT COUNT(*) as total FROM project";
                              $resCountProject = mysqli_query($connect, $qCountProject);
                              $totalProject = mysqli_fetch_object($resCountProject)->total;
                              ?>
                              <h3 class="mb-0"><?= $totalProject ?></h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                              <i class="fa-solid fa-graduation-cap" style="font-size: 2rem;"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="col-md-12 mb-4">
                      <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                          <h5>Kontak Terbaru</h5>
                          <a href="../contact/index.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                          <div class="table-responsive">
                            <table class="table table-striped">
                              <thead>
                                <tr>
                                  <th>No</th>
                                  <th>Nama</th>
                                  <th>Email</th>
                                  <th>Subjek</th>
                                  <th>Telepon</th>
                                  <th>Pesan</th>
                        
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                                $qContact = "SELECT * FROM contact ORDER BY id DESC LIMIT 5";
                                $resContact = mysqli_query($connect, $qContact);

                                if ($resContact && $resContact->num_rows > 0) {
                                  $no = 1;
                                  while ($contact = $resContact->fetch_object()) {
                                    // Pastikan properti yang diakses ada
                                    $name = isset($contact->name) ? htmlspecialchars($contact->name) : '-';
                                    $email = isset($contact->email) ? htmlspecialchars($contact->email) : '-';
                                    $subject = isset($contact->subject) ? htmlspecialchars($contact->subject) : '-';
                                    $phone = isset($contact->phone) ? htmlspecialchars($contact->phone) : '-';

                                    // Handle kolom pesan (disebut 'massage' di tabel)
                                    $massage = isset($contact->massage) ? htmlspecialchars($contact->massage) : '-';
                                    $shortMassage = strlen($massage) > 50
                                      ? substr($massage, 0, 50) . '...'
                                      : $massage;

                                    echo "<tr>
                                    <td>$no</td>
                                    <td>$name</td>
                                    <td>$email</td>
                                    <td>$subject</td>
                                    <td>$phone</td>
                                    <td>$shortMassage</td>

                                </tr>";
                                    $no++;
                                  }
                                } else {
                                  echo "<tr><td colspan='6' class='text-center'>Tidak ada data kontak</td></tr>";
                                }
                                ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        
      </div>
      <?php include '../../partials/footer.php'; ?>
    </div>
  </div>

  <?php include '../../partials/script.php'; ?>
</body>

</html>
                       