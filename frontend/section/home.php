<?php
include '../config/connection.php';

$qAbouts = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));

$service = "SELECT * FROM services";
$result_service = mysqli_query($connect, $service) or die(mysqli_error
($connect));

$item =$result->fetch_object(); 


$data_item = [];
while ($row = mysqli_fetch_assoc($result_service)){
  $data_items[] = $row['job'];
}
?>
<section id="hero" class="hero section dark-background">

      <img src="../storages/about/<?= $item->image?>" alt="" data-aos="fade-in" class="">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <h2><?= $item->name?></h2>
      <p class="lead">I have <span class="typed" 
      data-typed-items="<?= implode(',', $data_items)?>"></span></p>

    </section>