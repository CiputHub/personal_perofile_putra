<?php
include '../../app.php';
include './show.php';

     $qDelete = "DELETE FROM resumes WHERE id = '$resume->id'";
     $result = mysqli_query($connect, $qDelete) or die (mysqli_error($connect));

     if ($result){//kirim ke database

        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil dihapus'); window.location.href = '../../pages/resume/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal dihapus); window.location.href = '../../pages/resume/create.php';
            </script>
            ";

    }


?>
