<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Buy Amount - CoinFoxy"; 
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

      <!-- buy:amount: -->
      <div class="container mt-4 mb-5">
        <div class="text-center my-4">
          <?php 
      $steps = [
        0 => [
          'label' => "Buying Amount",
          'active' => true,
        ],
        1 => [
          'label' => "Payment",
        ],
        2 => [
          'label' => "Confirm Transaction",
        ],
        3 => [
          'label' => "Completed",
        ],
      ];
      include ('./parts/step.php');
          ?>
        </div>

        <div class="my-5 text-center">
          <h5 class="text-secondary font-weight-normal">Buying BTC from NaQiu168</h5>
          <div class="size-dec">
            <span class="text-muted">Last seen 6 minutes ago</span> <span class="text-muted">|</span> <span class="text-primary">999% Completed</span>
          </div>
        </div>

        <!-- form:purchase: -->
        <div class="w-container-sm mx-auto my-5">

          <p class="text-secondary size-input text-center text-md-left">Please enter purchase amount</p>

          <div class="my-4 pb-4 border-bottom">
            <form method="post" action="">

              <div class="d-sm-flex flex-wrap mx-n3 align-items-start mb-4">
                <div class="px-3 mb-4 flex-basis-sm-050">
                  <label class="text-muted size-input font-weight-normal" for="amount-crypto">BTC Amount *:</label>
                  <input class="form-control input-lg shadow-0 bg-hover-active" name="amount-crypto" id="amount-crypto">
                  <small class="text-danger">This field is required *</small>
                </div>

                <div class="px-3 mb-4 flex-basis-sm-050">
                  <label class="text-muted size-input font-weight-normal" for="amount-curr">MYR Amount:</label>
                  <input class="form-control input-lg shadow-0 bg-hover-active" name="amount-curr" id="amount-curr">
                </div>
              </div>

              <div class="text-center text-md-right mb-4">
                <button type="submit" class="btn btn-lg btn-theme px-4 rounded-pill">Buy Crypto</button>
              </div>

            </form>

            <div class="mt-5 size-sm text-muted text-center text-md-left">You will receive your Crypto immediately after seller has confirmed your payment.</div>

          </div>
        </div>
        <!-- /form:purchase -->

        <!-- ad detail: -->
        <div class="w-container-sm mx-auto my-5">
          <div class="my-4">

            <p class="text-secondary mb-4">Advertisement Details</p>

            <div class="d-sm-flex flex-wrap mx-n3 align-items-start mb-4">

              <div class="px-3 mb-4 flex-basis-sm-050">
                <label class="text-muted size-input font-weight-normal">Price</label>
                <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
                  <span>186,225.23</span> <span class="text-muted size-dec">MYR/BTC</span>
                </div>
              </div>

              <div class="px-3 mb-4 flex-basis-sm-050">
                <label class="text-muted size-input font-weight-normal">MYR Amount</label>
                <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
                  <span>0.00000412 BTC - 0.02980355 BTC</span>
                </div>
              </div>

              <div class="px-3 mb-4 flex-basis-sm-050">
                <label class="text-muted size-input font-weight-normal">Payment Method</label>
                <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
                  <span>MYR Wallet</span>
                </div>
              </div>

              <div class="px-3 mb-4 flex-basis-sm-050">
                <label class="text-muted size-input font-weight-normal">Location</label>
                <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
                  <span>Malaysia</span>
                </div>
              </div>

              <div class="px-3 mb-4 flex-basis-sm-050">
                <label class="text-muted size-input font-weight-normal">Payment Window</label>
                <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
                  <span>15 minutes</span>
                </div>
              </div>

            </div>
          </div>
        </div>
        <!-- /ad detail -->

      </div>
      <!-- /buy:amount -->


      <?php include ('./parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
