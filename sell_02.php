<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Payment - CoinFoxy"; 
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
    'label' => "Selling Amount",
    'active' => true,
  ],
  1 => [
    'label' => "Payment",
    'active' => true,
  ],
  2 => [
    'label' => "Completed",
  ],
];
include ('./parts/step.php');
          ?>
        </div>

        <div class="my-5 text-center">
          <h5 class="text-secondary font-weight-normal">Selling BTC to Jason Wong</h5>
          <div class="size-dec">
            <span class="text-muted">Last seen 6 minutes ago</span> <span class="text-muted">|</span> <span class="text-primary">999% Completed</span>
          </div>
        </div>

        <!-- form:payment: -->
        <div class="w-container-sm mx-auto my-5">

          <p class="text-secondary size-input text-center text-md-left">Payment Process Timer</p>

          <!-- transaction timer: -->
          <div class="mx-auto w-container-xm my-4">
            <div class="border bg-colour-active p-4 rounded text-center px-3">
              <div class="d-inline-flex align-items-center mx-n3">
                <div class="px-3">
                  <img class="wh-emblem" src="<?php echo $base; ?>/img/icon_clock.svg">
                </div>
                <div class="px-3">
                  <span class="text-secondary size-h1 font-weight-medium">00:14:59</span>
                </div>
              </div>
            </div>
          </div>
          <!-- /transaction timer -->

          <div class="my-4 pb-4 border-bottom">
            <form method="post" action="">

              <div class="d-sm-flex flex-wrap mx-n3 align-items-start mb-4">
                <div class="px-3 mb-4 flex-basis-sm-050">
                  <label class="text-muted size-input font-weight-normal" for="amount-crypto">BTC Amount *:</label>
                  <input class="form-control input-lg shadow-0 bg-hover-active" name="amount-crypto" id="amount-crypto" value="0.09" disabled>
                </div>

                <div class="px-3 mb-4 flex-basis-sm-050">
                  <label class="text-muted size-input font-weight-normal" for="amount-curr">Amount to be Paid:</label>
                  <input class="form-control input-lg shadow-0 bg-hover-active" name="amount-curr" id="amount-curr" value="5000.00 MYR" disabled>
                </div>
              </div>

              <!-- CTA: -->
              <div class="d-sm-flex flex-wrap mx-n3 mx-sm-0 align-items-start justify-content-center mb-4">
                <div class="px-3 mb-4 mb-sm-0 flex-basis-sm-033 text-center text-sm-left order-sm-1">
                  <button type="button" class="btn btn-primary btn-lg px-4 btn-block rounded-pill w-100 w-sm-auto" onclick="show_modal_confirm ()">Payment Received</button>
                </div>
        
                <div class="px-3 mb-4 mb-sm-0 flex-basis-sm-033 text-center text-sm-right">
                  <a href="" class="btn btn-outline-danger px-4 btn-lg btn-block rounded-pill w-100 w-sm-auto">Dispute</a>
                </div>
              </div>
              <!-- /CTA -->

            </form>

            <p class="size-sm text-muted mt-7">
              <span class="text-info">Notice</span>
              <br />
              <span>You are selling 0.009 BTC to Jason Wong. Your btc is temporarily frozen for this trade. After you have received payment from the buyer Please confirm that you have received the payment so the BTC can be released to buyer</span>
            </p>

          </div>
        </div>
        <!-- /form:payment -->

        <?php include ('./parts/payment_detail.php'); ?>

      </div>
      <!-- /buy:amount -->

      <?php include ('./parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

    <!-- modal: -->
    <div id="modal-confirm" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-confirm">
      <div class="modal-dialog" role="document">
        <div class="modal-content">

          <div class="modal-body">
            <div class="p-3 p-md-4 text-center">

              <img class="wh-emblem my-4" src="<?php echo $base; ?>/img/icon_deal.svg">

              <h5 class="text-secondary my-4">Confirmation</h5>

              <p class="text-muted my-4">Please make sure that you have already received the payment from the buyer.</p>

              <p class="text-muted my-4">We will send Bitcoin to the buyer. Proceed?</p>

              <div class="d-sm-flex flex-wrap align-items-start justify-content-center mt-5 mb-3">
                <div class="px-3 mb-4 mb-sm-0 flex-basis-sm-050 text-center text-sm-left order-sm-1">
                  <button type="button" class="btn btn-primary btn-lg px-4 rounded-pill btn-block" onclick="dismiss_modal_confirm ()">Yes</button>
                </div>
        
                <div class="px-3 mb-4 mb-sm-0 flex-basis-sm-050 text-center text-sm-right">
                  <button type="button" class="btn btn-outline-primary px-4 btn-lg rounded-pill btn-block" onclick="dismiss_modal_confirm ()">No</button>
                </div>
              </div>

            </div>
          </div>

        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div>
    <!-- /modal -->

<!-- example JS snippet to open and dismiss modal: -->
<script>
function show_modal_confirm () {
  var body = document.body;
  body.classList.add ("modal-open");
  var modal = document.getElementById ('modal-confirm');
  modal.classList.add ("in");
}

function dismiss_modal_confirm () {
  var body = document.body;
  body.classList.remove ("modal-open");
  var modal = document.getElementById ('modal-confirm');
  modal.classList.remove ("in");
}
</script>
<!-- /example JS snippet to open and dismiss modal -->

  </body>
</html>
