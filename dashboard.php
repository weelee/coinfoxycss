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
            <?php include ('./parts/userprofile.php'); ?>
          </div>
        </div>

        <div class="mb-4 d-grid grid-dashboard mx-n2">

          <div class="area-trans p-2">
            <div class="d-flex flex-column h-100">

              <div class="flex-shrink-0">
                <!-- transaction time: -->
                <div class="d-sm-flex mx-n2 mb-4">

                  <div class="px-2 mb-3 mb-sm-0 flex-basis-sm-033">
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

                  <div class="px-2 mb-3 mb-sm-0 flex-basis-sm-033">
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

                  <div class="px-2 mb-3 mb-sm-0 flex-basis-sm-033">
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
                <!-- /transaction time -->
              </div>

              <div class="flex-grow-1 mb-4">
                <div class="d-flex flex-column h-100">
                  <div class="flex-shrink-0 mb-3">
                    <div class="font-weight-medium text-muted">Transactions Statistics</div>
                  </div>
                  <div class="flex-grow-1">
                    <div class="p-3 p-sm-4 bg-white rounded h-100">

                      <!-- chart head: -->
                      <div class="d-sm-flex align-items-center mx-n3 mb-4">
                        <div class="px-3 flex-shrink-0">
                          <span class="size-h5 text-dark font-weight-medium">USD 999,999.99</span>
                        </div>
                        <div class="flex-grow-1"></div>
                        <div class="px-3 flex-shrink-0">
                          <ul class="list-inline my-0 size-dec text-muted has-text-active">
                            <li>
                              <span>1H</span>
                            </li>
                            <li>
                              <span>24H</span>
                            </li>
                            <li>
                              <span>1W</span>
                            </li>
                            <li class="active">
                              <span>1M</span>
                            </li>
                            <li>
                              <span>1Y</span>
                            </li>
                            <li>
                              <span>All</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <!-- /chart head -->

                      <!-- chart: -->
                      <div class="wh-chart chart-lg">
                        <canvas id="chart-transactions"></canvas>
                      </div>
                      <script> exampleGenerateChartAreaLg ('chart-transactions'); </script>
                      <!-- /chart -->

                    </div>
                  </div>
                </div>
              </div>

              <div class="flex-shrink-0">
                <div class="font-weight-medium text-muted">Volume Transactions</div>
                
                <div class="d-sm-flex flex-wrap mx-n2">

                  <div class="mt-3 px-2 flex-basis-sm-033">
                    <?php 
$cdata = [
  'id' => "btc",
  'svg' => "btc.svg",
  'name' => "Bitcoin",
  'curr' => "987,654.32 MYR",
  'change' => "+1.23%",
  'caret' => "caret_up.svg",
];
include ('./parts/card_vol.php');
                    ?>
                  </div>

                  <div class="mt-3 px-2 flex-basis-sm-033">
                    <?php 
$cdata = [
  'id' => "eth",
  'svg' => "eth.svg",
  'name' => "Etherium",
  'curr' => "12,345.67 MYR",
  'change' => "-0.98%",
  'caret' => "caret_down.svg",
  'border' => "#FEC567",
  'colour_start' => "rgba(254, 197, 103, .3)",
  'colour_end' => "rgba(254, 197, 103, 0)",
];
include ('./parts/card_vol.php');
                    ?>
                  </div>

                  <div class="mt-3 px-2 flex-basis-sm-033">
                    <?php 
$cdata = [
  'id' => "usdt",
  'svg' => "usdt.svg",
  'name' => "Teather",
  'curr' => "999,999.99 MYR",
  'change' => "+9.99%",
  'caret' => "caret_up.svg",
  'border' => "#2B7AFF",
  'colour_start' => "rgba(43, 122, 255, .3)",
  'colour_end' => "rgba(43, 122, 255, 0)",
];
include ('./parts/card_vol.php');
                    ?>
                  </div>

                  <div class="mt-3 px-2 flex-basis-sm-033">
                    <?php 
$cdata = [
  'svg' => "ltc.svg",
  'name' => "Litecoin",
  'curr' => "99.99 MYR",
  'change' => "0.00%",
  'border' => "#26A17B",
  'colour_start' => "rgba(38, 161, 123, .3)",
  'colour_end' => "rgba(38, 161, 123, 0)",
];
include ('./parts/card_vol.php');
                    ?>
                  </div>

                </div>
              </div>

            </div>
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
