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
                <h5>Detail Data Project</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/project/show.php';
                ?>
                <form>

                    <div class="mb-3">
                        <h6>Gambar</h6>
                        <img class="w-25" src="../../../storages/project/<?=$project->image?>" alt="" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="titleInput" class="form-label">Judul</label>
                        <input type="text" class="form-control" value="<?=$project->title?>" disabled>
                    </div>
    
                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" value="<?=$project->job?>" disabled>
                    </div>

                      <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" aria-label="Default select example" name="category" disabled>
                            <option disabled <?= empty ($project->category) ? 'selected' : ''?>>
                            Pilih kategori</option>
                            <option value="MultiMedia"  <?= ($project->category == 'Multimedia')? 'selected' : ''?>>MultiMedia</option>
                            <option value="Programing" <?= ($project->category == 'Programing')? 'selected' : ''?>>Programing</option>
                            <option value="Prestasi" <?= ($project->category == 'Prestasi')? 'selected' : ''?>>Prestasi</option>
                        </select>
                      </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea disabled name="description" class="form-control" id="descriptionInput" rows="5" ><?=$project->description?></textarea>  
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