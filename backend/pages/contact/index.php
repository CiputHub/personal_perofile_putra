<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    echo "<script>
    alert('anda sudah login');
    window.location.href='../user/login.php';
    </script>";
    exit();
}
$activePage = 'contact';
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';

$qcontacts = "SELECT * FROM contact";
$result = mysqli_query($connect, $qcontacts) or die(mysqli_error($connect));

?>

<!-- content -->
 <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4 mt-5">
                        <div class="card mb-4">
                            <div class="card-header d-flex align-item-center justify-content-between">
                                <h5 class="mt-2">Table contact</h5>
                                <!-- <a href="./create.php" class="btn btn-primary">Tambah</a> -->
                            </div>
                            <div class="card-body">
                               <table class="table table-bordered table-striped text-center">
                                <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Subjek</th>
                                <th>Nomor Telepon</th>
                                <th>Pesan</th>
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
                    
                                    <td class="text-uppercase" ><?= $item->name?></td>
                                    <td><?= $item->email?></td>
                                    <td class="text-uppercase" ><?= $item->subject?></td>
                                    <td class="text-uppercase" ><?= $item->phone?></td>
                                    <td class="text-uppercase" ><?= $item->massage?></td>
                                <td>
                                    <!-- <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success">Detail</a> -->
                                   
                                    <a href="../../action/contact/delete.php?id=<?= $item->id ?>" class="btn btn-danger" onclick="return confirm('apakah anda yakin?')">Hapus</a>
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