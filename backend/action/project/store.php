<?php
include '../../app.php';

    if(isset($_POST['tombol'])){   
    $title = escapeString($_POST['title']);
    $job = escapeString($_POST['job']);
    $category = escapeString($_POST['category']);
    $description = escapeString($_POST['description']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew= time() . ".png";


    $storages = "../../../storages/project/";
    if(move_uploaded_file($imageOld, $storages . $imageNew)){
        $qInsert = "INSERT INTO project(title, job, image, category, description) VALUES( '$title', '$job','$imageNew', '$category', '$description')";
        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>alert('Data Berhasil Ditambahkan'); window.location.href = '../../pages/project/index.php';
        </script>
        ";
        }else{
            echo"
            <script>alert(Data Gagal Ditambahkan); window.location.href = '../../pages/project/create.php';
            </script>
            ";

    }
    }

    ?>