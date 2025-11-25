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
                <h5>Edit Data blog</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/blog/show.php';
                ?>
                <form action="../../action/blog/update.php?id=<?= $blogs->id?>" method="POST" enctype="multipart/form-data"> 

                    <div class="mb-3">
                        <img class="w-25" src="../../../storages/blogs/<?=$blogs->images?>" alt="images">
                        <label for="imagesInput" class="form-label">pilih gambar</label>
                        <input type="file" name="images" class="form-control" id="imagesInput"></input>
                    </div>

                    <div class="mb-3">
                        <label for="dateInput" class="form-label">Tanggal</label>
                        <input type="date" name="date" class="form-control"  id="dateInput" required value="<?=$blogs->date?>">
                    </div>

                    <div class="mb-3">
                        <label for="authorInput" class="form-label">pengarang</label>
                        <input type="text" name="author" class="form-control" id="authorInput" placeholder="Masukan pengarang..." required value="<?=$blogs->author?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tittleInput" class="form-label">judul</label>
                        <input type="text" name="tittle" class="form-control" id="tittleInput" placeholder="Masukan Kode Pos..." required value="<?=$blogs->tittle?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">deskripsi</label>
                        <textarea name="description" id="description" class="form-control" placeholder="Masukan alamat..." rows="5"><?=$blogs->description?></textarea>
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