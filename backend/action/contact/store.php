<?php
include '../../app.php';


    if(isset($_POST['tombol'])){   
    $name = escapeString($_POST['name']);
    $email = escapeString($_POST['email']);
    $subject = escapeString($_POST['subject']);
    $massage = escapeString($_POST['massage']);

        $qInsert = "INSERT INTO contact (name, email, subject, massage) VALUES( '$name', '$email','$subject','$massage')";
        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>alert('Data Berhasil Ditambahkan'); window.location.href = '../../pages/contact/index.php';
        </script>
        ";
        }else{
            echo"
            <script>alert(Data gagal Ditambahkan); window.location.href = '../../pages/contact/create.php';
            </script>
            ";

    }
    

    ?>