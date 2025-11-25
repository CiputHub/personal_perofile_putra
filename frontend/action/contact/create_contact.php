<?php
    include '../../../config/connection.php';
    include '../../../config/escapeString.php';
    
    if(isset($_POST['tombol'])){
        $name = escapeString($_POST['name']);
        $email = escapeString($_POST['email']);
        $subject = escapeString($_POST['subject']);
        $phone = escapeString($_POST['phone']);
        $massage = escapeString($_POST['massage']);

        $qInsert = "INSERT INTO contact(name, email, subject, phone, massage) VALUES('$name', '$email', '$subject', '$phone', '$massage')";

        if (mysqli_query($connect, $qInsert)) {
        echo "
        <script>alert('Data Berhasil Ditambah');
         window.location.href ='../../index.php#contact';
        </script>
        ";
        }else{
            echo"
            <script>
            alert('Data Gagal Ditambah : " . mysqli_error($connect) . "';
            window.location.href ='../../index.php#contact';
            </script>
            ";

    }}
    

    ?>
