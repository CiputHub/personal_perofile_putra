<?php
include '../../app.php';
include './show.php';



$storages = "../../storages/blogs/";
//hapus gambar lama jika ada
//end harus benar 22 nya salah 1 error
//kalo or salah satu saja
        if(!empty($blogs->image) && file_exists($storages . $blogs->image)){
            unlink($storages . $blogs->image);
     }
//hapus data
     $qDelete = "DELETE FROM blogs WHERE id = '$blogs->id'";
     //mengirim pesan jke querydelete tolong dong di hapus
     $result = mysqli_query($connect, $qDelete) or die (mysqli_error($connect));

     //cek apakah data berhasil di hapus atau tidak
     if ($result){//kirim ke database

        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil dihapus'); window.location.href = '../../pages/blog/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal dihapus); window.location.href = '../../pages/blog/create.php';
            </script>
            ";

    }


?>
