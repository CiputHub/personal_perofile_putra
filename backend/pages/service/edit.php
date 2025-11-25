<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- contect -->
 <div id="layoutSidenav_content">
 <div class="row px-5 mt-5  justify-content-center">
    <div class="col-9">
        <div class="card">
            <div class="card-header">
                <h5>Edit Data service</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/service/show.php';
                ?>
                <form action="../../action/service/update.php?id=<?= $service->id ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <img class="w-25" src="../../action/service/update.php" alt="">
                        <label for="iconInput" class="form-label">pilih icon</label>
                        <input type="text" name="icon" class="form-control" id="iconInput" required value="<?= $service->icon ?>"></input>
                    </div>
            
                        <div class="mb-3">
                <label for="jobInput" class="form-label">job</label>
                <input type="text" name="job" id="jobInput" class="form-control" placeholder="Masukkan job social media..." required value="<?= $service->job ?>">
              </div>

              <button type="submit" class="btn btn-warning" name="tombol">Edit</button>
              <a href="./index.php" class="btn btn-secondary">Kembali</a>
            </form>
            </div>
        </div>
    </div>
 </div>

    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>