<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Create Ad - CoinFoxy"; 
include ('./parts/head.php'); 
?>
  </head>
  <body>

    <!-- area:top nav bar -->
    <div class="position-fixed w-100 xy-0 z-1 bg-white shadow">
      <?php include ('./parts/navbar.php'); ?>
    </div>
    <!-- /area:top nav bar -->

    <!-- area:page content: -->
    <div class="position-relative pt-menu z-0">

      <!-- form: -->
      <div class="container my-5">
        <div class="w-container-sm mx-auto">

          <h5 class="text-secondary font-weight-normal">Create New Advertisement</h5>

          <div class="d-sm-flex flex-wrap mx-n3 align-items-start my-4">

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-intent" class="text-muted size-input font-weight-normal">I want to</label>
              <div>
                <?php 
$cdata = [
  'id' => "ad-intent",
  'label' => "Buy",
  'options' => [
    "Sell",
    "Buy",
    "Trade",
  ],
  'classname_label' => "size-input",
  'disabled' => true,
];
include ('./parts/dropdown_form.php');
                ?>
              </div>
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050"><!-- spacer --></div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-crypto" class="text-muted size-input font-weight-normal">Cryptocurrency</label>
              <div>
                <?php 
$cdata = [
  'id' => "ad-crypto",
  'label' => "Bitcoin (BTC)",
  'svg' => "btc.svg",
  'options' => [
    "Bitcoin (BTC)",
    "Etherium (ETH)",
    "Teather (USDT)",
    "Bitcoin Cash (BCH)",
    "Litecoin (LTC)",
    "Ripple (XRP)",
    "Binance Coin (BNB)",
  ],
  'classname_label' => "size-input",
];
include ('./parts/dropdown_form.php');
                ?>
              </div>
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-price" class="text-muted size-input font-weight-normal">Market Price</label>
              <input id="ad-price" class="form-control input-lg shadow-0 bg-hover-active" name="ad-price" value="MYR 248,022.80">
            </div>

          </div>

          <hr class="mb-5" />

          <p class="text-secondary mb-4">Price</p>

          <div class="d-sm-flex flex-wrap mx-n3 align-items-start my-4">

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-fixed" class="text-muted size-input font-weight-normal">Fixed Price</label>
              <input id="ad-fixed" class="form-control input-lg shadow-0 bg-hover-active" name="ad-fixed" value="MYR 0.00">
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050"><!-- spacer --></div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-seller" class="text-muted size-input font-weight-normal">BTC Price that sellers see</label>
              <input id="ad-seller" class="form-control input-lg shadow-0 bg-hover-active" name="ad-seller" value="MYR 0.00">
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-you" class="text-muted size-input font-weight-normal">BTC Price that you pay</label>
              <input id="ad-you" class="form-control input-lg shadow-0 bg-hover-active" name="ad-you" value="MYR 0.00">
            </div>

          </div>

          <hr class="mb-5" />

          <p class="text-secondary mb-4">Amount</p>

          <div class="d-sm-flex flex-wrap mx-n3 align-items-start my-4">

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-amount" class="text-muted size-input font-weight-normal">Amount of BTC</label>
              <input id="ad-amount" class="form-control input-lg shadow-0 bg-hover-active" name="ad-amount" value="MYR 0.00">
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-max" class="text-muted size-input font-weight-normal">Maximum BTC Amount</label>
              <input id="ad-max" class="form-control input-lg shadow-0 bg-hover-active" name="ad-max" value="MYR 0.00">
            </div>

          </div>

          <hr class="mb-5" />

          <p class="text-secondary mb-4">Payment Details</p>

          <div class="d-sm-flex flex-wrap mx-n3 align-items-start my-4">

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-paymethod" class="text-muted size-input font-weight-normal">Payment Method</label>
              <div>
                <?php 
$cdata = [
  'id' => "ad-paymethod",
  'label' => "Bank Transfer",
  'options' => [
    "Bank Transfer",
    "Credit Card",
    "Cash and Carry",
    "Cheque",
    "Telegraphic Transfer",
    "Currency Exchange",
    "Western Digital",
    "Money Order",
  ],
  'classname_label' => "size-input",
];
include ('./parts/dropdown_form.php');
                ?>
              </div>
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-paywindow" class="text-muted size-input font-weight-normal">Payment Window</label>
              <div>
                <?php 
$cdata = [
  'id' => "ad-paywindow",
  'label' => "15 minutes",
  'options' => [
    "5 minutes",
    "10 minutes",
    "15 minutes",
    "20 minutes",
    "30 minutes",
  ],
  'classname_label' => "size-input",
];
include ('./parts/dropdown_form.php');
                ?>
              </div>
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="bank-name" class="text-muted size-input font-weight-normal">Bank</label>
              <div>
                <?php 
$cdata = [
  'id' => "bank-name",
  'label' => "Maybebank",
  'options' => [
    "AmBank",
    "AffinBank",
    "Bank Bumiputera",
    "CIMB Bank",
    "Deutche Bank",
    "HSBC",
    "Maybebank",
    "Petanian Bank",
    "Zeta Bank",
  ],
  'classname_label' => "size-input",
];
include ('./parts/dropdown_form.php');
                ?>
              </div>
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-acctno" class="text-muted size-input font-weight-normal">Bank Account Number</label>
              <input id="ad-acctno" class="form-control input-lg shadow-0 bg-hover-active" name="ad-acctno" value="1234567890123456">
            </div>

            <div class="px-3 mb-4 flex-basis-sm-050">
              <label for="ad-acctname" class="text-muted size-input font-weight-normal">Bank Account Name</label>
              <input id="ad-acctname" class="form-control input-lg shadow-0 bg-hover-active" name="ad-acctname" value="Jason Wong">
            </div>

          </div>


          <!-- CTA: -->
          <div class="d-sm-flex flex-wrap mx-n3 mx-sm-0 align-items-start justify-content-center mb-4">
            <div class="px-3 mb-4 mb-sm-0 flex-basis-sm-033 text-center text-sm-left order-sm-1">
              <button type="button" class="btn btn-primary btn-lg px-4 btn-block rounded-pill">Create Ad</button>
            </div>
    
            <div class="px-3 mb-4 mb-sm-0 flex-basis-sm-033 text-center text-sm-right">
              <a href="" class="btn btn-outline-primary px-4 btn-lg btn-block rounded-pill">Cancel</a>
            </div>
          </div>
          <!-- /CTA -->

        </div>
      </div>
      <!-- /form -->


      <?php include ('./parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
