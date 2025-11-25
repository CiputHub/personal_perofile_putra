<?php
include '../../app.php';
include './show.php';


$storages = "../../storages/project/";
//hapus gambar lama jika ada
//end harus benar 22 nya salah 1 error
//kalo or salah satu saja
        if(!empty($project->image) && file_exists($storages . $project->image)){
            unlink($storages . $project->image);
     }
//hapus data
     $qDelete = "DELETE FROM project WHERE id = '$project->id'";
     $result = mysqli_query($connect, $qDelete) or die (mysqli_error($connect));

     //cek apakah data berhasil di hapus atau tidak
     if ($result){//kirim ke database

        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil dihapus'); window.location.href = '../../pages/project/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal dihapus); window.location.href = '../../pages/project/create.php';
            </script>
            ";

    }


?>
