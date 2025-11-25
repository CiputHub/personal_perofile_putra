<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo "<script>
    alert('anda sudah login');
    window.location.href='../user/login.php';
    </script>";
    exit();
}

$activePage = 'blog';
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qblogs = "SELECT * FROM blogs";
$result = mysqli_query($connect, $qblogs) or die(mysqli_error($connect));
 
?>

<!-- content -->
      <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4 mt-5">
                        <div class="card mb-4">
                            <div class="card-header d-flex align-item-center justify-content-between">
                                <h5 class="mt-2">Table blog</h5>
                                <a href="./create.php" class="btn btn-primary">Tambah</a>
                            </div>
                            <div class="card-body">
                               <table class="table table-bordered table-striped text-center">
                                <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Tanggal</th>
                                <th>Pengarang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while($item = $result->fetch_object()):
                           
                            ?>
                                <tr>
                                   <td><?= $no?></td>
                                    <td>
                                        <img src="../../../storages/blogs/<?=$item->images?>"
                                        alt="gambar" width="100" height="100">
                                    </td>
                                    
                                    <td class="text-uppercase" ><?= $item->date?></td>
                                    <td class="text-uppercase" ><?= $item->author?></td>

                                     <td>
                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success">Detail</a>
                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning">Edit</a>
                                        <a href="../../action/blog/delete.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('apakah anda yakin?')">Hapus</a>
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