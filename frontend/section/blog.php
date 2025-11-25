<?php
include '../config/connection.php';

// Ambil 3 blog terbaru
$qBlog = "SELECT * FROM blogs ORDER BY id DESC LIMIT 3";
$result_blog = mysqli_query($connect, $qBlog) or die(mysqli_error($connect));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<section id="blog" class="services section">
  <!-- Section Title -->
  <div class="container section-title d-flex justify-content-between align-items-center" data-aos="fade-up">
    <div>
      <h2>Blog</h2>
      <p>berisi artikel-artikel tentang diriku</p>
    </div>
   
  </div>
    <div class="row g-4 px-5">
      <?php while ($item = $result_blog->fetch_object()): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                   <img src="../storages/blogs/<?php echo $item->images; ?>" class="card-img-top" alt="<?php echo $item->tittle; ?>" style="height:200px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title text-uppercase"><?php echo $item->tittle; ?></h5>
                        <p class="text-muted mb-3">
                          <?= $item->date ?> | 
                          <i class="bi bi-person"></i> <?= $item->author ?>
                       </p>

                        <p class="card-text text-muted">
                            <?php echo substr($item->description, 0, 100); ?>...
                        </p>
                         <a href="blog_detail.php?id=<?= $item->id ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                    </div>
                </div>
            </div>
            
 
        <!-- Tombol Lihat Selengkapnya muncul di bawah card ke-2 -->
      
    
      <?php endwhile; ?>
        <div class="col-12 text-center mt-3">
          <a href="all-blogs.php" class="btn btn-primary">
            Lihat Selengkapnya <i class="bi bi-arrow-right"></i>
          </a>
        </div>
    </div>
  </div>
</section>