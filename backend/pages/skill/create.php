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
                <h5>Tambah Data skill</h5>
            </div>
            <div class="card-body">
                <form action="../../action/skill/store.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="skillInput" class="form-label">skill</label>
                        <input type="text" name="skill" class="form-control" id="skillInput" placeholder="Masukan skill anda..." required>
                    </div>

                    <div class="mb-3">
                        <label for="percentInput" class="form-label">Persen</label>
                        <input type="number" name="percent" class="form-control" id="percentInput" placeholder="Masukan Persen anda..." required>
                    </div>

                     <div class="mb-3">
                        <label for="descriptionInput" class="form-label">deskripsi</label>
                        <input type="text" name="description" class="form-control" id="descriptionInput" placeholder="Masukan description anda..." required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-3" name="tombol">Tambah</button>
                    <a href="./index.php" class="btn btn-primary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
 </div>

    <?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
    ?>