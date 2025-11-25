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
                <h5>Detail Data skill</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/skill/show.php';
                ?>
                <form>

                    <div class="mb-3">
                        <label for="dateInput" class="form-label">tanggal</label>
                        <input type="date" class="form-control" value="<?=$skill->date?>" disabled>
                    </div>
    
                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" value="<?=$skill->job?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="placeInput" class="form-label">tempat</label>
                        <input type="text" class="form-control" value="<?=$skill->place?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">deskripsi</label>
                        <input type="text" class="form-control" value="<?=$skill->description?>" disabled>
                    </div>


                    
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