<?php
include 'partials/header.php';
?>

<body class="index-page-webkit-user-select:none;">

<?php include 'partials/sidebar.php';?>

  <main class="main">

    <!-- Hero Section -->
  <?php include 'section/home.php';?>
    <!-- /Hero Section -->


    <!-- About Section -->
         <?php include 'section/about.php';?>
  <!-- /About Section -->

   <!-- blog Section -->
       <?php include 'section/blog.php';?>
   <!-- /Services Section -->
    

    <!-- Skills Section -->
           <?php include 'section/skill.php';?>
   <!-- /Skills Section -->

    <!-- Resume Section -->
       <?php include 'section/resume.php';?>
   <!-- /Resume Section -->

    <!-- Portfolio Section -->
       <?php include 'section/project.php';?>
   <!-- /Portfolio Section -->

    
    <!-- stat Section -->
        <?php include 'section/service.php';?>
   <!-- /Stats Section -->
   

    

    <!-- Contact Section -->
    <?php include 'section/contact.php';?>
  <!-- /Contact Section -->

  </main>

  <?php include 'partials/footer.php';?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <?php include 'partials/script.php';?>

</body>

</html>