<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Home - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white shadow">
      <?php include ('parts/navbar.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0">

      <?php include ('parts/hero_banner.php'); ?>

      <?php include ('parts/table_stocks.php'); ?>
      
      <?php include ('parts/market_trend.php'); ?>

      <?php include ('parts/list_ads.php'); ?>

      <?php include ('parts/improve.php'); ?>

      <?php include ('parts/calculator.php'); ?>

      <?php include ('parts/applaystore.php'); ?>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
