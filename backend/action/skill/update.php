<?php
//ini patch
include '../../app.php';
include './show.php';

    if(isset($_POST['tombol'])){   
    $skill = escapeString($_POST['skill']);
    $percent = escapeString($_POST['percent']);
    $description = escapeString($_POST['description']);

    }
// update data sesuai id

    $qUpdate = "UPDATE skills SET skill='$skill', percent='$percent', description='$description' WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result){//kirim ke database


        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil diedit'); window.location.href = '../../pages/skill/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal diedit); window.location.href = '../../pages/skill/create.php';
            </script>
            ";

    }

    ?>