<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo "<script>
    alert('anda sudah login');
    window.location.href='../user/login.php';
    </script>";
    exit();
}



$activePage = 'about';
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
$qAbouts = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));

?>
    
                  <div id="layoutSidenav_content">
                     <body class="text-uppercase"> 
                <main>
                    <div class="container-fluid px-4 mt-5">
                        <div class="card mb-4">
                            <div class="card-header d-flex align-item-center justify-content-between">
                                <h5 class="mt-2">Table Abouts</h5>
                                <a href="./create.php" class="btn btn-primary">Tambah</a>
                            </div>
                            <div class="card-body">
                               <table class="table table-bordered table-striped text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Nama</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Email</th>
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
                                        <img src="../../../storages/about/<?= $item->image?>"
                                        alt="gambar" width="100" height="100">
                                    </td>
                                    <td class="text-uppercase" ><?= $item->name?></td>
                                    <td class="text-uppercase" ><?= $item->born?></td>
                                    <td><?= $item->email?></td>       
                                    <td>
                                        <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success">Detail</a>
                                        <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning">Edit</a>
                                        <a href="../../action/about/delete.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('apakah anda yakin?')">Hapus</a>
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

                        </body>           
<?php
    include '../../partials/footer.php';
    include '../../partials/script.php';
?>