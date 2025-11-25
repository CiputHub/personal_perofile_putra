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
                <h5>Tamnbah Data blogs</h5>
            </div>
            <div class="card-body">
                <form action="../../action/blog/store.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="imagesInput" class="form-label">pilih gambar</label>
                        <input type="file" name="images" class="form-control" id="imagesInput" required>
                    </div>

                    <div class="mb-3">
                        <label for="dateInput" class="form-label">Tanggal lahir</label>
                        <input type="date" name="date" class="form-control"  id="dateInput" required>
                    </div>

                    <div class="mb-3">
                        <label for="authorInput" class="form-label">Pengarang</label>
                        <input type="text" name="author" class="form-control" id="authorInput" placeholder="Masukan nama pengarang..."  required>
                    </div>

                    <div class="mb-3">
                        <label for="tittleInput" class="form-label">Judul</label>
                        <input type="text" name="tittle" class="form-control" id="tittleInput" placeholder="Masukan Judul..."  required>
                    </div>

                    <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" class="form-control" placeholder="Masukan deskripsi..." rows="5" ></textarea>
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