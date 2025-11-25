<?php
include '../../app.php';

session_start();
//hapus semua session
session_unset();
session_destroy();

 echo "<script>
            alert('anda telah logout');
            window.location.href='../../pages/user/login.php'  //redirect ke halaman login
        </script>";

?>