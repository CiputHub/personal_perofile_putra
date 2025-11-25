<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- contect -->
     <div id="layoutSidenav_content">
 <div class="row px-5 mt-5 justify-content-center">
    <div class="col-9 ">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Tambah Data About</h5>
            </div>
            <div class="card-body ">
                <form action="../../action/about/store.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nameInput" class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" id="nameInput" placeholder="Masukan nama anda..." required>
                    </div>
                    <div class="mb-3">
                        <label for="bornInput" class="form-label">Tanggal lahir</label>
                        <input type="date" name="born" class="form-control"  id="bornInput" required>
                    </div>
                    <div class="mb-3">
                        <label for="zip_codeInput" class="form-label">Kode pos</label>
                        <input type="number" name="zip_code" class="form-control" id="zip_codeInput" placeholder="Masukan Kode Pos..." required>
                    </div>
                    <div class="mb-3">
                        <label for="emailInput" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="emailInput" placeholder="Masukan Email..."  required>
                    </div>
                    <div class="mb-3">
                        <label for="phoneInput" class="form-label">No.telepon</label>
                        <input type="text" name="phone" class="form-control" id="phoneInput" placeholder="Masukan No.telepon..."  required>
                    </div>
                    <div class="mb-3">
                        <label for="total_projectInput" class="form-label">Total Project</label>
                        <input type="number" name="total_project" class="form-control " id="total_projectInput" placeholder="Masukan Total Project..."  required>
                    </div>
                    <div class="mb-3">
                        <label for="workInput" class="form-label">Pekerjaan Sekarang</label>
                        <input type="text" name="work" class="form-control" id="workInput" placeholder="Masukan Pekerjaan Sekarang..."  required>
                    </div>
                    <div class="mb-3">
                        <label for="addresInput" class="form-label">alamat</label>
                        <textarea name="addres" id="addresInput" class="form-control" placeholder="Masukan alamat..." rows="5" ></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="imageInput" class="form-label">pilih gambar</label>
                        <input type="file" name="image" class="form-control" id="imageInput" required></input>
                    </div>

                      <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea name="description" id="descriptionInput" class="form-control" placeholder="Masukan alamat..." rows="5" ></textarea>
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