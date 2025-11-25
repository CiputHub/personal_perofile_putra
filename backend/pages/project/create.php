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
                <h5>Tambah Data Project</h5>
            </div>
            <div class="card-body">
                <form action="../../action/project/store.php" method="POST" enctype="multipart/form-data">
                
                    <div class="mb-3">
                        <label for="imageInput" class="form-label">pilih gambar</label>
                        <input type="file" name="image" class="form-control" id="imageInput" required></input>
                    </div>

                    <div class="mb-3">
                        <label for="titleInput" class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" id="titleInput" placeholder="Masukan Judul..."  required>
                    </div>

                    <div class="mb-3">
                        <label for="jobInput" class="form-label">Pekerjaan Sekarang</label>
                        <input type="text" name="job" class="form-control" id="jobInput" placeholder="Masukan Pekerjaan Sekarang..."  required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" >Kategory</label>
                       <select class="form-select" aria-label="Default select example" name="category" required>
                            <option selected>Pilih kategori</option>
                            <option value="MultiMedia">MultiMedia</option>
                            <option value="Programing">Programing</option>
                            <option value="Prestasi">Prestasi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" id="descriptionInput" placeholder="Masukan deskripsi..."  rows="5" ></textarea>  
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