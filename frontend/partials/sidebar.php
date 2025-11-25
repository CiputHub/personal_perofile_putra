<?php
include '../config/connection.php';

// Ambil data about
$qAbouts = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbouts) or die(mysqli_error($connect));
$item = $result->fetch_object(); 

// Ambil data social links
$qSocmed = "SELECT * FROM socmeds"; // pastikan tabelnya sesuai
$socmed = mysqli_query($connect, $qSocmed) or die(mysqli_error($connect));
?>  

<header id="header" class="header bg-dark d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
       <img src="temp_user/assets/img/wonosobo1.jpeg" alt="" class="img-fluid rounded-circle">
    </div>

    <a href="#hero" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="temp_user/assets/img/logo.png" alt=""> -->
      <h1 class="sitename text-light"><?= $item->name?></h1>
    </a>

    <div class="social-links text-center ">
    
      <?php while($s = $socmed->fetch_object()): ?>
        <a href="<?= $s->link ?>" target="_blank">
          <i class="bi bi-<?= strtolower($s->icon) ?> text-white"></i>
        </a>
      <?php endwhile; ?>
    </div>
    </div>

    <nav id="navmenu" class="navmenu text-dark">
      <ul>
        <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i>HOME</a></li>
        <li><a href="#about"><i class="bi bi-person navicon"></i> ABOUT</a></li>
        <li><a href="#blog"><i class="bi bi-newspaper navicon"></i> BLOGS</a></li>
        <li><a href="#skills"><i class="bi bi-images  navicon"></i> SKILL</a></li>
        <li><a href="#resume"><i class="bi bi-file-earmark-text navicon"></i> RESUME</a></li>
        <li><a href="#portfolio"><i class="bi bi-journal-bookmark-fill navicon"></i> PROJECT</a></li>
        <li><a href="#stats"><i class="bi bi-hdd-stack navicon"></i> SERVICE</a></li>
        <!-- <li class="dropdown"><a href="#"><i class="bi bi-menu-button navicon"></i> <span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="#">Dropdown 1</a></li>
            <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="#">Deep Dropdown 1</a></li>
                <li><a href="#">Deep Dropdown 2</a></li>
                <li><a href="#">Deep Dropdown 3</a></li>
                <li><a href="#">Deep Dropdown 4</a></li>
                <li><a href="#">Deep Dropdown 5</a></li>
              </ul>
            </li>
            <li><a href="#">Dropdown 2</a></li>
            <li><a href="#">Dropdown 3</a></li>
            <li><a href="#">Dropdown 4</a></li>
          </ul>
        </li> -->
        <li><a href="#contact"><i class="bi bi-envelope navicon"></i> CONTACT</a></li>
      </ul>
    </nav>

  </header>
  