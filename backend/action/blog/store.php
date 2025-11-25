    <?php
    include '../../app.php';

    if(isset($_POST['tombol'])){
    $date = escapeString($_POST['date']);
    $author = escapeString($_POST['author']);
    $tittle = escapeString($_POST['tittle']);
    $description= escapeString($_POST['description']);
    $imageOld = $_FILES['images']['tmp_name'];
    $imageNew= time() . ".png";
    

    $storages = "../../../storages/blogs/";
    if(move_uploaded_file($imageOld, $storages . $imageNew)){
        $qInsert = "INSERT INTO blogs(images, date, author, tittle, 
        description) VALUES('$imageNew', '$date', '$author', '$tittle', '$description')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>alert('Data Berhasil Ditambahkan'); window.location.href = '../../pages/blog/index.php';
        </script>
        ";
        }else{
            echo"
            <script>alert(Data gagal Ditambahkan); window.location.href = '../../pages/blog/create.php';
            </script>
            ";

    }
    }

    ?>