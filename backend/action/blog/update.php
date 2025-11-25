<?php
//ini patch
include '../../app.php';
include './show.php';


    if(isset($_POST['tombol'])){
    $imageNew= $blogs->images;
    $date = escapeString($_POST['date']);
    $author = escapeString($_POST['author']);
    $tittle = escapeString($_POST['tittle']);
    $description= escapeString($_POST['description']);


    $storages = "../../../storages/blogs/";
     //cek apakah user menguplod gambar baru
     if(!empty($_FILES['images']['tmp_name'])) {
        $imageOld = $_FILES['images']['tmp_name'];
        $imageNew= time() . ".png";

        //hapus gambar lama jika ada
        if(!empty($blogs->images) && file_exists($storages . $blogs->images)){
            unlink($storages . $blogs->images);
     }

     //simpan gambar baru
     move_uploaded_file($imageOld, $storages . $imageNew);
    }
// update data sesuai id

    $qUpdate = "UPDATE blogs SET images='$imageNew', date='$date', author='$author', tittle='$tittle', description='$description'  WHERE id='$id'";
    

     //update ke databse
    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result){//kirim ke database


        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil Didedit'); window.location.href = '../../pages/blog/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal Didedit); window.location.href = '../../pages/blog/create.php';
            </script>
            ";

    }
} 
    ?>