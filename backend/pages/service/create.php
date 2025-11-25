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
                <h5>Tambah Data service</h5>
            </div>
            <div class="card-body">
                <form action="../../action/service/store.php"  method="POST" enctype="multipart/form-data">
                
                    <div class="mb-3">
                        <label for="iconInput" class="form-label">pilih icon</label>
                        <input type="text" name="icon" class="form-control" id="iconInput" placeholder="Masukan nama logo..." required>
                    </div>

                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" name="job" class="form-control" id="jobInput" placeholder="Masukan Pekerjaan Sekarang..."  required>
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