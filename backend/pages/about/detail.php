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
                <h5>Detail Data about</h5>
            </div>
            <div class="card-body">
                <?php
                include '../../action/about/show.php';
                ?>
                <form>
                    <div class="mb-3">
                        <label for="nameInput" class="form-label">Nama</label>
                        <input type="text" class="form-control" value="<?=$about->name?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="bornInput" class="form-label">Tanggal lahir</label>
                        <input type="date" class="form-control" value="<?=$about->born?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="zip_codeInput" class="form-label">Kode pos</label>
                        <input type="number" class="form-control" value="<?=$about->zip_code?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="emailInput" class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?=$about->email?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="phoneInput" class="form-label">No.telepon</label>
                        <input type="text" class="form-control" value="<?=$about->phone?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="total_projectInput" class="form-label">Total Project</label>
                        <input type="number" class="form-control" value="<?=$about->total_project?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="workInput" class="form-label">Pekerjaan Sekarang</label>
                        <input type="text" class="form-control" value="<?=$about->work?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="addresInput" class="form-label">alamat</label>
                        <textarea class="form-control" rows="5" disabled><?=$about->addres?></textarea>
                    </div>

                    <div class="mb-3">
                        <h6>Gambar</h6>
                        <img class="w-25" src="../../../storages/about/<?= $about->image ?>" alt="">
                    </div>

                   <div class="mb-3">
                        <label for="descriptionInput" class="form-label">Deskripsi</label>
                        <textarea class="form-control" rows="5" disabled><?=$about->description?></textarea>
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