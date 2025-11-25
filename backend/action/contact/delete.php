<?php
include '../../app.php';

// Ambil ID dari GET
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "
    <script>
        alert('ID tidak valid');
        window.location.href='../../pages/contact/index.php';
    </script>
    ";
    exit();
}

// Cek apakah data dengan ID itu ada
$qSelect = "SELECT * FROM contact WHERE id = $id";
$result = mysqli_query($connect, $qSelect);

if (!$result) {
    die("Query error: " . mysqli_error($connect));
}

$contact = mysqli_fetch_object($result);

if (!$contact) {
    echo "
    <script>
        alert('Data tidak ditemukan');
        window.location.href='../../pages/contact/index.php';
    </script>
    ";
    exit();
}

// Jika ada, lanjut hapus
$qDelete = "DELETE FROM contact WHERE id = $id";
$resultDelete = mysqli_query($connect, $qDelete);

if ($resultDelete) {
    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location.href='../../pages/contact/index.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Data gagal dihapus');
        window.location.href='../../pages/contact/index.php';
    </script>
    ";
}
?>
