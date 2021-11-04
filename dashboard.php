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
                      <div class="d-sm-flex align-items-center mx-n3">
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
'svg' => "eth.svg",
'name' => "Etherium",
'curr' => "12,345.67 MYR",
'change' => "-0.98%",
'caret' => "caret_down.svg",
];
include ('./parts/card_vol.php');
                    ?>
                  </div>

                  <div class="mt-3 px-2 flex-basis-sm-033">
                    <?php 
$cdata = [
'svg' => "usdt.svg",
'name' => "Teather",
'curr' => "999,999.99 MYR",
'change' => "+9.99%",
'caret' => "caret_up.svg",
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
];
include ('./parts/card_vol.php');
                    ?>
                  </div>

                </div>
              </div>

            </div>
          </div>

          <div class="area-port p-2">
            <div class="p-3 bg-white rounded h-100">
              <div class="d-grid grid-port mx-n3">

                <div class="area-profile px-3">
                  <div class="">
                    <p class="font-weight-medium text-dark">My Portfolio</p>
                    <p class="size-sm text-warning">999% Completion Rate</p>
                  </div>
                </div>

                <div class="area-value px-3">
                  <div class="">

                    <!-- value row: -->
                    <div class="d-flex mx-n3 align-items-center my-4">
                      <div class="px-3 flex-basis-040 border-right">
                        <span class="text-muted">Value</span>
                      </div>
                      <div class="px-3 flex-grow-1 text-right">
                        <h5 class="text-primary">USD 12,345</h5>
                      </div>
                    </div>
                    <!-- /value row -->

                    <!-- crypto row: -->
                    <div class="d-flex mx-n3 align-items-center my-4">
                      <div class="px-3 flex-basis-040 border-right">
                        <img class="wh-coin" src="<?php echo $base; ?>/img/btc.svg">
                      </div>
                      <div class="px-3 flex-grow-1 text-right">
                        <div class="text-muted"><span>BTC</span></div>
                        <h5 class="my-0 text-muted font-weight-medium">23,456</h5>
                      </div>
                    </div>
                    <!-- /crypto row -->

                    <!-- crypto row: -->
                    <div class="d-flex mx-n3 align-items-center my-4">
                      <div class="px-3 flex-basis-040 border-right">
                        <img class="wh-coin" src="<?php echo $base; ?>/img/eth.svg">
                      </div>
                      <div class="px-3 flex-grow-1 text-right">
                        <div class="text-muted"><span>ETH</span></div>
                        <h5 class="my-0 text-muted font-weight-medium">34,567</h5>
                      </div>
                    </div>
                    <!-- /crypto row -->

                    <!-- crypto row: -->
                    <div class="d-flex mx-n3 align-items-center my-4">
                      <div class="px-3 flex-basis-040 border-right">
                        <img class="wh-coin" src="<?php echo $base; ?>/img/usdt.svg">
                      </div>
                      <div class="px-3 flex-grow-1 text-right">
                        <div class="text-muted"><span>USDT</span></div>
                        <h5 class="my-0 text-muted font-weight-medium">45,678</h5>
                      </div>
                    </div>
                    <!-- /crypto row -->

                    <!-- crypto row: -->
                    <div class="d-flex mx-n3 align-items-center my-4">
                      <div class="px-3 flex-basis-040 border-right">
                        <img class="wh-coin" src="<?php echo $base; ?>/img/ltc.svg">
                      </div>
                      <div class="px-3 flex-grow-1 text-right">
                        <div class="text-muted"><span>LTC</span></div>
                        <h5 class="my-0 text-muted font-weight-medium">90,123</h5>
                      </div>
                    </div>
                    <!-- /crypto row -->

                  </div>
                </div>

                <div class="area-activity px-3">
                  <div class="mt-4 mt-sm-0 mt-md-4">
                    <p class="font-weight-medium text-dark">Recent Activity</p>

                    <!-- activity row: -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-shrink-0">
                          <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
                        </div>
                        <div class="px-3 flex-grow-1 text-right">
                          <span class="text-muted size-xs">Le Anh Tai | 12 July 21 | 11:30 PM</span>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-basis-050 size-sm">
                          <div class="text-primary">Bought Etherium</div>
                          <div>
                            <div class="d-inline-block wh-orb rounded-circle bg-success"></div> <div class="d-inline-block text-muted">Success</div>
                          </div>
                        </div>
                        <div class="px-3 flex-basis-050 text-right size-sm">
                          <div class="text-primary">+0,00004591 ETH</div>
                          <div class="text-muted">MYR 1,567.89</div>
                        </div>
                      </div>
                    </div>
                    <!-- /activity row -->

                    <!-- activity row: -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-shrink-0">
                          <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
                        </div>
                        <div class="px-3 flex-grow-1 text-right">
                          <span class="text-muted size-xs">Le Anh Tai | 12 July 21 | 11:30 PM</span>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-basis-050 size-sm">
                          <div class="text-primary">Sold Elerium</div>
                          <div>
                            <div class="d-inline-block wh-orb rounded-circle bg-danger"></div> <div class="d-inline-block text-muted">Failure</div>
                          </div>
                        </div>
                        <div class="px-3 flex-basis-050 text-right size-sm">
                          <div class="text-primary">+0,00004591 ETH</div>
                          <div class="text-muted">MYR 1,567.89</div>
                        </div>
                      </div>
                    </div>
                    <!-- /activity row -->

                    <!-- activity row: -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-shrink-0">
                          <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
                        </div>
                        <div class="px-3 flex-grow-1 text-right">
                          <span class="text-muted size-xs">Le Anh Tai | 12 July 21 | 11:30 PM</span>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-basis-050 size-sm">
                          <div class="text-primary">Exchanged Bitcoin</div>
                          <div>
                            <div class="d-inline-block wh-orb rounded-circle bg-warning"></div> <div class="d-inline-block text-muted">Pending</div>
                          </div>
                        </div>
                        <div class="px-3 flex-basis-050 text-right size-sm">
                          <div class="text-primary">+0,00004591 ETH</div>
                          <div class="text-muted">MYR 1,567.89</div>
                        </div>
                      </div>
                    </div>
                    <!-- /activity row -->

                    <!-- activity row: -->
                    <div class="mb-4">
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-shrink-0">
                          <img class="wh-icon-activity" src="<?php echo $base; ?>/img/icon_activity.svg">
                        </div>
                        <div class="px-3 flex-grow-1 text-right">
                          <span class="text-muted size-xs">Le Anh Tai | 12 July 21 | 11:30 PM</span>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mx-n3 my-1">
                        <div class="px-3 flex-basis-050 size-sm">
                          <div class="text-primary">Bought Etherium</div>
                          <div>
                            <div class="d-inline-block wh-orb rounded-circle bg-success"></div> <div class="d-inline-block text-muted">Success</div>
                          </div>
                        </div>
                        <div class="px-3 flex-basis-050 text-right size-sm">
                          <div class="text-primary">+0,00004591 ETH</div>
                          <div class="text-muted">MYR 1,567.89</div>
                        </div>
                      </div>
                    </div>
                    <!-- /activity row -->

                    <div class="text-center">
                      <a class="size-sm cursor-pointer">View all</a>
                    </div>

                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>

      </div>

      <?php include ('parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
