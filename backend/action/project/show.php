    <?php
if(!isset($_GET['id'])){
    echo "
    <script>
        alert('Tidak Bisa Memilih ID ini');
        window.location.href='../../pages/project/index.php';
        </script>
    ";
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM project WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or die (mysqli_error($connect));

$project = $result->fetch_object();
if(!$project) {
    die("data tidak ditemukan");
}
