<?php
include '../../app.php';

    if(isset($_POST['tombol'])){
    $name = escapeString($_POST['name']);
    $born = escapeString($_POST['born']);
    $addres = escapeString($_POST['addres']);
    $zip_code = escapeString($_POST['zip_code']);
    $email = escapeString($_POST['email']);
    $phone = escapeString($_POST['phone']);
    $total_project = escapeString($_POST['total_project']);
    $work = escapeString($_POST['work']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew= time() . ".png";
    $description= escapeString($_POST['description']);

  
    $storages = "../../../storages/about/";
    if(move_uploaded_file($imageOld, $storages . $imageNew)){
        $qInsert = "INSERT INTO abouts(name, born, addres, zip_code, email, phone, total_project, work, 
        image, description) VALUES('$name', '$born', '$addres', '$zip_code', '$email', '$phone', '$total_project', '$work', '$imageNew', '$description')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>alert('Data Berhasil Ditambahkan'); window.location.href = '../../pages/about/index.php';
        </script>
        ";
        }else{
            echo"
            <script>alert(Data Gagal Ditambahkan); window.location.href = '../../pages/about/create.php';
            </script>
            ";

    }
    }

    ?>