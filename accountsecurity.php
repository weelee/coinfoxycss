<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Account & Security - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white shadow">
      <?php include ('parts/navbar_postlogin.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0 bg-content">

      <div class="container py-5">

        <div class="d-sm-flex align-items-center mx-n3 mb-4">
          <div class="px-3 mb-4 mb-sm-0 flex-shrink-0">
            <?php 
$datab = [
  0 => [
    'label' => "Dashboard",
  ],
  1 => [
    'label' => "Account & Security",
    'active' => true,
  ],
  2 => [
    'label' => "Trades",
  ],
  3 => [
    'label' => "Wallet",
  ],
];
include ('./parts/tab_nav.php');
            ?>
          </div>

          <div class="d-none d-sm-block flex-grow-1"><!-- spacer --></div>

          <div class="px-3 px-md-4 mb-4 mb-sm-0 flex-shrink-0 text-center">
            <?php include ('./parts/userprofile.php'); ?>
          </div>
        </div>

        <div class="mb-4 d-grid grid-dashboard mx-n2">

          <div class="area-trans p-2">
            <?php include ('./parts/content_acctsec.php'); ?>
          </div>

          <div class="area-port p-2">
            <?php include ('./parts/card_portfolio.php'); ?>
          </div>

        </div>

      </div>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
