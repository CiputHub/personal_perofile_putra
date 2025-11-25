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
                <h5>Edit Data project</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/project/show.php';
                ?>
                <form action="../../action/project/update.php?id=<?=$project->id?>" method="POST" enctype="multipart/form-data"> 
                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/project/<?=$project->image?>" alt="">
                        <label for="imageInput" class="form-label">pilih gambar</label>
                        <input type="file" name="image" class="form-control" id="imageInput"></input>
                    </div>

                    <div class="mb-3">
                        <label for="titleInput" class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" id="titleInput" placeholder="Masukan judul..." required value="<?=$project->title?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan</label>
                        <input type="text" name="job" class="form-control" id="jobInput" placeholder="Masukan Pekerjaan..."  required value="<?=$project->job?>">
                    </div>

                       <div class="mb-3">
                        <label for="categoryInput" class="form-label">Kategori</label>
                        <select class="form-select"  id="categoryInput" aria-label="Default select example" name="category" required value="<?=$project->category?>">
                            <option disabled <?= empty ($project->category)? 'selected' : ''?>>
                            Pilih kategori</option>
                            <option value="MultiMedia"  <?= ($project->category == 'Multimedia')? 'selected' : ''?>>MultiMedia</option>
                            <option value="Programing" <?= ($project->category == 'Programing')? 'selected' : ''?>>Programing</option>
                            <option value="Prestasi" <?= ($project->category == 'Prestasi')? 'selected' : ''?>>Prestasi</option>
                        </select>
                      </div>
                      
                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                       <textarea name="description" id="description" class="form-control" placeholder="Masukan alamat..." rows="5"><?=$project->description?></textarea>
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