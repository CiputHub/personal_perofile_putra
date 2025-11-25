<?php
include '../../app.php';
include './show.php';

     $qDelete = "DELETE FROM skills WHERE id = '$skill->id'";
     $result = mysqli_query($connect, $qDelete) or die (mysqli_error($connect));

     if ($result){

        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil dihapus'); window.location.href = '../../pages/skill/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal dihapus); window.location.href = '../../pages/skill/create.php';
            </script>
            ";

    }


?>
