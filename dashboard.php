<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Dashboard - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white">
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
    'active' => true,
  ],
  1 => [
    'label' => "Account & Security",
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
            <div class="d-inline-flex align-items-center">
              <div class="px-3">
                <div 
                  class="wh-img-profile rounded-circle bg-repeat-none bg-size-cover"
                  style="background-image:url('<?php echo $base; ?>/img/sample-profile-pic.png');"
                ></div>
              </div>
              <div class="px-3">
                <span class="text-muted">Louglas Dim</span>
              </div>
            </div>
          </div>
        </div>

        <div class="mb-4 d-grid grid-dashboard mx-n3">

          <div class="area-trans py-2 px-3">
            <div class="d-sm-flex mx-n2">

              <div class="p-2 mb-2 mb-sm-0">
                <?php 
$cdata = [
  'svg' => "icon_buy.svg",
  'title' => "Buy",
  'desc' => "Transaction completed",
  'num' => 21,
];
include ('./parts/card_trans.php');
                ?>
              </div>

              <div class="p-2 mb-2 mb-sm-0">
                <?php 
$cdata = [
  'svg' => "icon_sell.svg",
  'title' => "Sell",
  'desc' => "Transaction completed",
  'num' => 27,
];
include ('./parts/card_trans.php');
                ?>
              </div>

              <div class="p-2 mb-2 mb-sm-0">
                <?php 
$cdata = [
  'svg' => "icon_duration.svg",
  'title' => "Minutes",
  'desc' => "Average completion time",
  'num' => 13,
];
include ('./parts/card_trans.php');
                ?>
              </div>

            </div>
          </div>

          <div class="area-stat py-2 px-3">
            <div class="p-3 bg-white rounded">
              chart
            </div>
          </div>

          <div class="area-vol py-2 px-3">
            volume transactions
          </div>

          <div class="area-port py-2 px-3">
            portfolio
          </div>

        </div>

      </div>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
