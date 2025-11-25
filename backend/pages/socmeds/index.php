<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo "<script>
    alert('anda belum login');
    window.location.href='../user/login.php';
    </script>";
    exit();
}

$activePage = 'socmeds';
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qsocmeds = "SELECT * FROM socmeds";
$result = mysqli_query($connect, $qsocmeds) or die(mysqli_error($connect));

?>

<!-- content -->
 <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4 mt-5">
                        <div class="card mb-4">
                            <div class="card-header d-flex align-item-center justify-content-between">
                                <h5 class="mt-2">Table socmeds</h5>
                                <a href="./create.php" class="btn btn-primary">Tambah</a>
                            </div>
                            <div class="card-body">
                               <table class="table table-bordered table-striped text-center">
                                <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Ikon</th>
                                <th>link</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($item = $result->fetch_object()):

                            ?>
                                <tr>
                                    <td class="text-uppercase" ><?= $no ?></td>
                                    <td class="text-uppercase" ><i class="<?= $item->icon ?>" style="font-size: 2rem;"></i></td>
                                    <td ><?= $item->link ?></td>
                                    <td>
                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning">Edit</a>
                                        <a href="../../action/socmeds/delete.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('apakah anda yakin?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
  

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>