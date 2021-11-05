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
    'active' => true,
  ],
  2 => [
    'label' => "Confirm Transaction",
    'active' => true,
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

  <!-- form:payment: -->
  <div class="w-container-sm mx-auto my-5">

    <p class="text-secondary size-input text-center text-md-left mb-5">Verifying Transaction</p>

    <div class="my-4 pb-4 border-bottom">
      <form method="post" action="">

        <div class="d-sm-flex flex-wrap mx-n3 align-items-start mb-4">
          <div class="px-3 mb-4 flex-basis-sm-050">
            <label class="text-muted size-input font-weight-normal" for="amount-crypto">Buying BTC Amount *:</label>
            <input class="form-control input-lg shadow-0 bg-hover-active" name="amount-crypto" id="amount-crypto" value="0.09" disabled>
          </div>

          <div class="px-3 mb-4 flex-basis-sm-050">
            <label class="text-muted size-input font-weight-normal" for="amount-curr">Payment Amount:</label>
            <input class="form-control input-lg shadow-0 bg-hover-active" name="amount-curr" id="amount-curr" value="5000.00 MYR" disabled>
          </div>
        </div>

        <!-- CTA: -->
        <div class="d-sm-flex flex-wrap mx-n3 mx-sm-0 align-items-start mb-4">
          <div class="px-3 px-md-4 mb-4 mb-sm-0 flex-basis-sm-033 text-center text-sm-right">
            <button type="button" class="btn btn-primary btn-lg btn-block px-4 rounded-pill">Summon (3:00)</button>
          </div>
  
          <div class="px-3 px-md-4 mb-4 mb-sm-0 flex-basis-sm-033 text-center">
            <a href="" class="btn btn-outline-primary px-4 btn-lg btn-block rounded-pill">Cancel Trade</a>
          </div>

          <div class="px-3 px-md-4 mb-4 mb-sm-0 flex-basis-sm-033 text-center text-sm-left">
            <a href="" class="btn btn-outline-danger px-4 btn-lg btn-block rounded-pill">Dispute</a>
          </div>
        </div>
        <!-- /CTA -->

      </form>

      <p class="size-sm text-muted mt-7">
        <span class="text-info">Notice</span>
        <br />
        <span>You are buying 0.009 BTC from Naqiu 168. The Bitcoin from this seller is locked to secure this transaction; please wait for the seller to confirm the payment.</span>
      </p>

    </div>
  </div>
  <!-- /form:payment -->

  <!-- payment detail: -->
  <div class="w-container-sm mx-auto my-5">
    <div class="my-4">

      <p class="text-secondary mb-4">Payment Details</p>

      <div class="d-sm-flex flex-wrap mx-n3 align-items-start mb-4">

        <div class="px-3 mb-4 flex-basis-sm-050">
          <label class="text-muted size-input font-weight-normal">Account Holder Name</label>
          <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
            <span>Naquiddin</span>
          </div>
        </div>

        <div class="px-3 mb-4 flex-basis-sm-050">
          <label class="text-muted size-input font-weight-normal">Payment Reference</label>
          <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
            <span>#1234567890</span>
          </div>
        </div>

        <div class="px-3 mb-4 flex-basis-sm-050">
          <label class="text-muted size-input font-weight-normal">Bank Name</label>
          <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
            <span>Maybank</span>
          </div>
        </div>

        <div class="px-3 mb-4 flex-basis-sm-050">
          <label class="text-muted size-input font-weight-normal">Bank Account Number</label>
          <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input">
            <span>123456789012</span>
          </div>
        </div>

      </div>

      <p class="size-sm text-muted">
        <span class="text-danger">Important!</span>
        <br />
        <span>Please ensure you have entered the correct details when making the transfer, otherwise the trade will be cancelled</span>
      </p>

    </div>
  </div>
  <!-- /payment detail -->

</div>
<!-- /buy:amount -->
