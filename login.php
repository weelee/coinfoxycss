<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Login - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white shadow">
      <?php include ('parts/navbar_login.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0">

      <?php include ('parts/content_login.php'); ?>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
