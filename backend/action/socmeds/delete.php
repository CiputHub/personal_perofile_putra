<?php
include '../../app.php';
include './show.php';


$storages = "../../storages/socmed/";
        if(!empty($socmed->image) && file_exists($storages . $socmed->image)){
            unlink($storages . $socmed->image);
     }
//hapus data
     $qDelete = "DELETE FROM socmeds WHERE id = '$socmed->id'";
     //mengirim pesan jke querydelete tolong dong di hapus
     $result = mysqli_query($connect, $qDelete) or die (mysqli_error($connect));

     //cek apakah data berhasil di hapus atau tidak
     if ($result){//kirim ke database

        //kalau berhasil kembali ke halamn index
        echo "
        <script>alert('Data Berhasil dihapus'); window.location.href = '../../pages/socmeds/index.php';
        </script>
        ";
        //kalau gagal kembali ke halaman create
        }else{
            echo"
            <script>alert(Data Gagal dihapus); window.location.href = '../../pages/socmeds/create.php';
            </script>
            ";

    }


?>
