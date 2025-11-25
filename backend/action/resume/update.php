<?php
//ini patch
include '../../app.php';
include './show.php';

   if(isset($_POST['tombol'])){
    $date = escapeString($_POST['date']);
    $job = escapeString($_POST['job']);
    $place = escapeString($_POST['place']);
    $description = escapeString($_POST['description']);
    }
// update data sesuai id

    $qUpdate = "UPDATE resumes SET  date='$date', job='$job', place='$place', description='$description'  WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result){//kirim ke database


        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil diedit'); window.location.href = '../../pages/resume/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal diedit); window.location.href = '../../pages/resume/create.php';
            </script>
            ";

    }

    ?>