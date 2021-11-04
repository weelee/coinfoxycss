
<!--------- ads list: --------->
<div class="position-relative mb-7">
  <div class="container">

    <div class="d-sm-flex align-items-center mx-n3 mb-4">
      <div class="flex-shrink-0 px-3 mb-4 mb-sm-0">
        <?php 
$datab = [
  0 => [
    'label' => "Buying Bitcoin",
    'classname' => "h5",
    'active' => true,
  ],
  1 => [
    'label' => "Selling Bitcoin",
    'classname' => "h5 text-inactive",
    'active' => false,
  ],
];
include ('./parts/tab_nav.php');
        ?>
      </div>

      <div class="flex-grow-1 px-3 mb-4 mb-sm-0"><!-- spacer --></div>

      <div class="flex-shrnk-0 px-3 mb-4 mb-sm-0">

        <?php 
$cdata = [
  'svg' => "btc.svg",
  'label' => "Etherium Coin (USDT)",
  'options' => [
    "Bitcoin (BTC)",
    "Etherium (ETH)",
    "Teather (USDT)",
    "Bitcoin Cash (BCH)",
    "Litecoin (LTC)",
    "Ripple (XRP)",
    "Binance Coin (BNB)",
  ],
]; 
include ('./parts/dropdown.php');
        ?>

      </div>
    </div>

    <div class="mb-4 mb-md-5">
      <?php include ('./parts/item_ad.php'); ?>

      <?php include ('./parts/item_ad.php'); ?>

      <?php include ('./parts/item_ad.php'); ?>

      <?php include ('./parts/item_ad.php'); ?>

      <?php include ('./parts/item_ad.php'); ?>
    </div>

    <div class="d-sm-flex align-items-center mx-n2">
      <div class="px-2 mb-5 mb-sm-0 text-center text-sm-left">
        <button class="btn btn-lg btn-theme rounded-pill px-4">Create Your Ad</button>
      </div>
      <div class="flex-grow-1"><!-- spacer --></div>
      <div class="px-2 text-center">
        <?php include ('./parts/pagination.php'); ?>
      </div>
    </div>

  </div>
</div>
<!--------- /ads list --------->
