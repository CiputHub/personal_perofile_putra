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
                <h5>Edit Data resume</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/resume/show.php';
                ?>
                <form action="../../action/resume/update.php?id=<?=$resume->id?>" method="POST" enctype="multipart/form-data"> 
 
                    <div class="mb-3">
                        <label for="dateInput" class="form-label">Tanggal</label>
                        <input type="text" name="date" class="form-control" id="dateInput" placeholder="Masukan judul..." required value="<?=$resume->date?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" name="job" class="form-control" id="jobInput" placeholder="Masukan Pekerjaan..."  required value="<?=$resume->job?>">
                    </div>
                    <div class="mb-3">
                        <label for="placeInput" class="form-label">Tempat</label>
                        <input type="text" name="place" class="form-control" id="placeInput" placeholder="Masukan Pekerjaan..."  required value="<?=$resume->place?>">
                    </div>
                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">deskripsi</label>
                        <input type="text" name="description" class="form-control" id="descriptionInput" placeholder="Masukan Pekerjaan..."  required value="<?=$resume->description?>">
                    </div>
                
                    <button type="submit" class="btn btn-primary me-3" name="tombol">Edit</button>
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