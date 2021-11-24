<?php include ('./parts/prep.php'); ?><!DOCTYPE html>
<html>
  <head>
<?php 
$title = "Complete - CoinFoxy"; 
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

      <!-- buy:complete: -->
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
          'active' => true,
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

        <!-- transaction summary: -->
        <div class="w-container-sm mx-auto my-5">

          <p class="text-secondary size-input text-center text-md-left mb-5">Transaction Completed</p>

          <div class="my-4 pb-4 border-bottom">
            
            <div class="text-center my-5">
              <div class="d-inline-block">
                <img class="wh-emblem" src="<?php echo $base; ?>/img/icon_complete.svg">
                
                <div class="my-4">
                  <span class="text-success">Trade Completed</span>
                  <br />
                  <span class="text-dark">You have received 0.009 BTC from NaqQu168</span>
                </div>

                <div class="my-4">
                  <label class="text-muted size-input font-weight-normal">Your new BTC balance:</label>
                  <div class="border border-input bg-input rounded bg-muted py-2 px-3 size-input text-primary">
                    <span>0.109 BTC</span>
                  </div>
                </div>
              </div>
              
            </div>

          </div>
        </div>
        <!-- /transaction summary -->

        <!-- rate: -->
        <div class="w-container-sm mx-auto my-5">

          <p class="text-secondary size-input text-center text-md-left mb-5">Rate NaQiu168</p>

          <div class="w-container-xm mx-auto my-4 pb-4">

            <form action="" method="post">
            
              <!-- star rating: -->
              <div class="d-flex justify-content-center mx-n2 mb-4">

                <div class="px-2 fill-primary cursor-pointer">
                  <svg id="star" class="wh-img-profile" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42"><path d="M21,2.46l4.6,14.16H40.5l-12,8.76,4.6,14.16L21,30.79,9,39.54l4.6-14.16-12-8.76H16.4Z" /></svg>
                </div>

                <div class="px-2 fill-primary cursor-pointer">
                  <svg id="star" class="wh-img-profile" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42"><path d="M21,2.46l4.6,14.16H40.5l-12,8.76,4.6,14.16L21,30.79,9,39.54l4.6-14.16-12-8.76H16.4Z" /></svg>
                </div>

                <div class="px-2 fill-primary cursor-pointer">
                  <svg id="star" class="wh-img-profile" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42"><path d="M21,2.46l4.6,14.16H40.5l-12,8.76,4.6,14.16L21,30.79,9,39.54l4.6-14.16-12-8.76H16.4Z" /></svg>
                </div>

                <div class="px-2 fill-primary cursor-pointer">
                  <svg id="star" class="wh-img-profile" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42"><path d="M21,2.46l4.6,14.16H40.5l-12,8.76,4.6,14.16L21,30.79,9,39.54l4.6-14.16-12-8.76H16.4Z" /></svg>
                </div>

                <div class="px-2 fill-muted cursor-pointer">
                  <svg id="star" class="wh-img-profile" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 42 42"><path d="M21,2.46l4.6,14.16H40.5l-12,8.76,4.6,14.16L21,30.79,9,39.54l4.6-14.16-12-8.76H16.4Z" /></svg>
                </div>

              </div>
              <!-- /star rating -->

              <div class="d-flex justify-content-center mx-n3 mb-4 size-dec text-dark">
                <div class="px-3 cursor-pointer">
                  <span>Good Seller</span>
                </div>
                <div class="px-3 cursor-pointer">
                  <span>Excellent</span>
                </div>
                <div class="px-3 cursor-pointer">
                  <span>Trusted</span>
                </div>
                <div class="px-3 cursor-pointer">
                  <span>Fast</span>
                </div>
              </div>

              <div class="my-5">
                <label for="user-comment" class="font-weight-normal size-input text-muted">Enter your feedback</label>
                <textarea id="user-comment" class="form-control shadow-0" rows="7" placeholder="Type here"></textarea>
              </div>

              <div class="my-5 text-center">
                <button type="submit" class="btn btn-lg btn-primary px-5 rounded-pill">Submit</button>
              </div>

            </form>

          </div>
        </div>
        <!-- /rate -->

      </div>
      <!-- /buy:complete -->


      <?php include ('./parts/footer.php'); ?>

    </div>
    <!-- /area:page content -->

  </body>
</html>
