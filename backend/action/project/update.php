<?php
//ini patch
include '../../app.php';
include './show.php';

   if(isset($_POST['tombol'])){
    $title = escapeString($_POST['title']);
    $job = escapeString($_POST['job']);
    $title = escapeString($_POST['title']);
    $category = escapeString($_POST['category']);
    $description = escapeString($_POST['description']);
    
    $storages = "../../../storages/project/";
    $imageNew = $project->image; 
     //cek apakah user menguplod gambar baru
     if(!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew= time() . ".png";

        //hapus gambar lama jika ada
        if(!empty($project->image) && file_exists($storages . $project->image)){
            unlink($storages . $project->image);
     }

     //simpan gambar baru
     move_uploaded_file($imageOld, $storages . $imageNew);
    }
// update data sesuai id

    $qUpdate = "UPDATE project SET title='$title', job='$job',  image='$imageNew', category='$category', description='$description'  WHERE id='$id'";
    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result){//kirim ke database


        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil Diedit'); window.location.href = '../../pages/project/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal Diedit); window.location.href = '../../pages/project/create.php';
            </script>
            ";

    }
} 
    ?>